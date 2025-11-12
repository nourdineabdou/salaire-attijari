<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ReglesSalaire;
use App\Models\Historique;
use Carbon\Carbon;
use App\Models\Auth\User;
use App\Models\Matricule;
use App\Models\Compte;
use Illuminate\Support\Facades\File;
// auth
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class SalireController extends Controller
{
    // Your controller methods go here
    public function index($id)
    {

        $institution = ReglesSalaire::find($id);
        if (request()->ajax()) {
              return datatables()->of(Historique::where("regles_salaire_id", $id))
                  ->addColumn('action', function ($regle) use ($institution) {
                      $actions = [
                          [
                              'label' => 'Telecharger Fichier',
                              'onclick' => 'telechargerFichier(\'' . route('salaires.download', $regle->id) . '\')',
                              'permission' =>true
                          ],
                      ];
                      return view('components.buttons.action', compact('actions'));
                  })
                    ->addColumn('user', function ($regle) {
                        return $regle->user ? $regle->user->name : 'N/A';
                    })
                  ->editColumn('file_path', function ($regle) {
                      return '<a href="' . asset($regle->file_path) . '" target="_blank">Télécharger</a>';
                  })
                    ->editColumn('date', function ($regle) {
                        // date avec heure et minute
                        return Carbon::parse($regle->date)->format('d/m/Y H:i');
                    })
                    ->editColumn('montant_Total', function ($regle) {
                        return number_format($regle->montant_Total / 100, 2, ',', ' ') . ' MRU';
                    })
                    ->editColumn('nbres_lignes', function ($regle) {
                        // placer le nombre de lignes en centre
                        return '<div class="text-center">' . $regle->nbres_lignes . '</div>';
                    })
                    ->rawColumns(['action', 'file_path', 'nbres_lignes'])
                    ->addIndexColumn()
                    ->make(true);
          }

          return view('pages.salaires.index', [
              'actions' => [
                  [
                      'label' => 'Integrer  Salaire',
                      'url' => route('salaires.create', $institution->id),
                      'permission' => true
                  ]
              ],
              'title' => "liste des salaires de l'institution " . $institution->nom,
                'institution' => $institution
          ]);

    }
    public function show($id)
    {

        return view('salire.show', [
            'salaire' => DB::table('salaires')->find($id),
            'title' => __('Salaires Details')
        ]);
    }
    public function create($id)
    {
        $institution = ReglesSalaire::find($id);
        return view('pages.salaires.create', [
            'title' => __('Create Salire'),
            'institution' => $institution
        ]);
    }
    public function store(Request $request , $id)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:xlsx,xls,txt',
        ],
            [
                'fichier.required' => 'Le fichier est requis.',
                'fichier.file' => 'Le fichier doit être un fichier valide.',
                'fichier.mimes' => 'Le fichier doit être au format xlsx, xls ou txt.',
            ]
    );

        $regle = ReglesSalaire::find($id);
        if($regle->extension == 'xlsx' || $regle->extension == 'xls'){
            $response =   $this->salaire_rim($request->file('fichier')->path() , $regle , $request);
        }
        else{
            $response =   $this->snimBanque($request->file('fichier')->path() , $regle);
        }
        $file = $request->file('fichier');
        //$path = $file->store('uploads');
        $res = $response[0];
         // metrre des comptes dans la base de donnee
        //$res = collect(["90000007220"]);
        if($res->count()){
            // contruire le tableau des erreurs
            $comptes = $res->map(function ($item) {
                return [
                    'numero' => $item,
                    'motif' => 'Compte clôturé ou compte inactif'
                ];
            })->toArray();

            //dd($comptes);
            // retourner les erreurs comptes et le chemin vers le fichier
            // $request->file('fichier')->path()
            Storage::delete(Storage::files('public/mon_dossier'));
            // mettre le fichier dans le dossier de stockage
            $filename = $request->file('fichier')->getClientOriginalName();
            // placer le fichier dans le dossier de stockage
            Storage::putFileAs('public/mon_dossier', $request->file('fichier'), $filename);
            // le chemin vers le fichier absolu depuis le dossier de stockage
            $cheminFichier = Storage::path('public/mon_dossier/' . $filename);
            //dd($cheminFichier);
            // le chemin vers le fichier absolu depuis la machine
            // comme c:/laragon/www/salaire_attijaribanque/storage/app/public/{$filename}


            //$cheminFichierAbsolu = realpath($cheminFichier);

            return redirect()->back()->with('errors', $comptes)->with('cheminFichier', $cheminFichier);

        }else{
            $histo =  new Historique;
            $histo->date = Carbon::now();
            $histo->user_id = Auth::user()->id;
            $histo->regles_salaire_id = $regle->id;
            $histo->montant_Total = $response[1];
            $histo->nbres_lignes = $response[2];
            $file = $request->file('fichier');

            $histo->save();
            $fileID = 'fichier-'.$histo->id.'.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/file'), $fileID);
            $histo->path_file = 'assets/files/'.$fileID;
            $histo->save();
            return redirect()->back()->with('success', [
                'count' => $response[2], // nombre de lignes intégrées
                'montant' => $response[1], // montant total
                'fichier' => route('salaires.export', $id) // lien de téléchargement du fichier de sortie
            ]);
            //return response()->json(['id' => $histo->id, 'success' => true, 'message' => 'Le fichier est prêt à être téléchargé.']);
    }
    }
    public function edit($id)
    {
        // Logic to show a form for editing an existing resource
    }
    public function update($r)
    {
        // Logic to update an existing resource
    }
    // telecharger le fichier
    public function download($id)
    {
        $historique = Historique::find($id);
        return response()->download(public_path($historique->path_file));
    }
    public function destroy($id)
    {
        // Logic to delete a resource
    }

    public function get_sapce($nb){
        $l = "";
        for ($i=1; $i<=$nb  ; $i++) {
            $l .=" ";
        }
        return $l;
    }


    public function salaire_rim($path , $regle , $request){

        $data = collect();
        $path_dest = public_path("move/".$regle->name_file. '.txt');
        $espace = explode(',',$regle->nbespace);
        $ordre = explode(',',$regle->ordre);
        $extension = $request->file('fichier')->getClientOriginalExtension();
        if($extension == 'xls'){
           $donnees =  $this->lireFichierXls($path);
        }else{
            $donnees = $this->lireFichierXlsx($path);
        }
        $i = 0;
        $debutFile = false;
        $debut_trans = true;
        $ligne ='';
       // dd(11);
        $d = $this->get_montant($donnees , $regle , $extension);
        $montant = $d[0];
        $rows = $d[1];
        $cle_rows = $regle->cle_entete.$this->entierVersChaineSixCaracteres($rows);
        //dd($cle_rows);
       // $cl= $this->entierVersChaineSixCaracteres($regle->cle_entete);
        $mont = $cle_rows.$this->get_0($montant);
        $ligne =  str_replace("montant", $mont, $regle->entete) ;
        $ligne =  str_replace("date", Carbon::now()->format('dmy'), $ligne) ;
        File::put($path_dest, $ligne."\n");
        $error = false;
        $data_compte = Collect();
        foreach ($donnees as $row) {
            $chaine = $row;
            //dd($chaine);
            if(isset($chaine[0]) && trim($chaine[0]) === trim($ordre[0])){
                $debutFile = true;
            }
            elseif( $debutFile == true && $chaine[0] != '' )  {
                $detaillCompte = null;
                if(Matricule::where('regles_salaire_id' ,$regle->id )->first() ){
                   $matricule =  Matricule::where('matricule' , trim($chaine[$regle->matricule]))->first();
                   if($matricule) $detaillCompte = Compte::where( 'ncp'  ,$matricule->compte)->first();
                    else  $error= true;
                }else {
                    $detaillCompte = Compte::where( 'ncp'  , $chaine[$regle->compte])->first();
                }
                //$this->get_formation_compte($chaine[$regle->compte]);
                if($detaillCompte  && !$error){
                    $dtcomp = '00013'.$detaillCompte->age.$detaillCompte->ncp;
                    //dd($espace[0]);
                    $ligne ='2'.$this->get_sapce( (int) $espace[0] -strlen("2") );
                    $ligne .="A".$this->get_sapce( (int) $espace[1] - strlen("A"));
                    $ligne .='ABM'.$this->get_sapce( (int) $espace[2]- strlen('ABM'));
                    $ligne .=trim($dtcomp).$this->get_sapce($espace[3]- strlen(trim($dtcomp)));
                    $sl = trim($detaillCompte->clc).$this->get_0( (float) $chaine[$regle->montant]*100).'VIREMENT';
                    $ligne .=$sl.$this->get_sapce( (int) $espace[4]- strlen($sl));
                    $ligne .=$regle->nom_virement;
                    File::append($path_dest, $ligne."\n");
                }
                else{
                    $error = true;
                    if(Matricule::where('regles_salaire_id' ,$regle->id )->first() && !$matricule){
                        $data_compte->push(trim($chaine[$regle->matricule]));
                    }
                    elseif(!$detaillCompte){
                        $data_compte->push($chaine[$regle->compte]);
                    }
                }

            }
            $i++;
        }

        return  [$data_compte , ($montant/100) , $rows]  ;

        //File::move($path_dest, public_path("move/".$regle->name_file. '.txt'));

    }

    public function get_formation_compte($compte){
        $script = str_replace("compte", "'".$compte."'", $this->requete);
        ini_set('max_execution_time', 9000);
        $req = DB::connection('oracle')->select($script);
          return $req;
    }

    public function save_comptes(){
        ini_set('max_execution_time', 9000);
        $req = DB::connection('oracle')->select($this->bkcom);
        Compte::query()->delete();
        //dd(json_decode(json_encode($req)));
        foreach ($req as $key => $value) {
           $cmp = new Compte();
           $cmp->age = trim($value->age);
           $cmp->ncp = trim($value->ncp);
           $cmp->clc = trim($value->clc);
           $cmp->save();
        }
       //ompte::insert($req->toArray());
    }

    function entierVersChaineSixCaracteres(int $nombre): string
    {
        return str_pad($nombre, 6, '0', STR_PAD_LEFT);
    }
    public function save_matricules($path= "C:\Users\848295\Desktop\code\\snimmatricule.xlsx"){
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
         $spreadsheet = $reader->load($path);
         $worksheet = $spreadsheet->getActiveSheet();
         $debutFile = false;
         foreach ($worksheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $r = '';
            $i= 0;
            foreach ($cellIterator as $cell) {
                if($i == 0) $r .= $cell->getCalculatedValue();
                else $r .=';'.$cell->getCalculatedValue();
                $i++;
            }

            $ligne = '';
            $chaine = explode(';' , $r);
            //dd($chaine);
            if($debutFile == false &&  isset($chaine[0])  && trim($chaine[0]) === "Agence"){
                $debutFile = true;
                //dd($chaine[0]);
            }
            elseif($debutFile)    {

                   // dd(trim($chaine[2]));
                    $matricule = new Matricule;
                    $matricule->regles_salaire_id = 6;
                    $matricule->matricule = trim($chaine[2]);
                    $matricule->compte = trim($chaine[3]);
                    $matricule->save();

                //dd(trim($chaine[2]));

            }
        }
        return "les matricules sont enrigistres";
    }
    public function lireFichierXls($cheminFichier)
    {
    $reader = new Xls();
    $spreadsheet = $reader->load($cheminFichier);
    $worksheet = $spreadsheet->getActiveSheet();
    $donnees = [];
    foreach ($worksheet->getRowIterator() as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        $ligne = [];
        foreach ($cellIterator as $cell) {
            $ligne[] = $cell->getCalculatedValue();
        }
        $donnees[] = $ligne;
    }

    return $donnees;
    }

    public function lireFichierXlsx($cheminFichier)
    {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($cheminFichier);
        $worksheet = $spreadsheet->getActiveSheet();
        $donnees = [];

        foreach ($worksheet->getRowIterator() as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $ligne = [];
            foreach ($cellIterator as $cell) {
                $ligne[] = $cell->getCalculatedValue();
            }
            $donnees[] = $ligne;
        }

        return $donnees;
    }

    public function get_0($salaire){
      $nb=  strlen(trim($salaire.''));
      $rest = 20-$nb;
      $zeoro = '';
      for ($i=1; $i <$rest ; $i++) {
           $zeoro .='0';
      }
       $nbtotal = strlen($zeoro.trim($salaire.''));
       if($nbtotal == 20)
            return $zeoro.trim($salaire.'');
        elseif($nbtotal <20)
             {
                for ($i=1; $i <=20-$nbtotal ; $i++) {
                    $zeoro .='0';
               }
                return $zeoro.trim($salaire.'');
             }
    }

    public function get_montant($donnees , $regle , $extension){

        $espace = explode(',',$regle->nbespace);
        $ordre = explode(',',$regle->ordre);
        $i = 0;
        $montant = 0;
        $debutFile = false;
        //$ligne = '';
        //$ligne .='1';
       // $ligne .=$regle->entete;
        $j = 0;

        foreach ($donnees as $row) {
            $chaine = $row;
            //dd($chaine);
            if( $debutFile ==false &&  isset($chaine[0])  && trim($chaine[0]) === trim($ordre[0])){
                $debutFile = true;
                //dd($chaine[$regle->montant]);
            }
            elseif( $debutFile == true && $chaine[0] != '' )  {
                //dd($chaine[$regle->montant]);
                // prendre le montant en reel
                $montant += (float) $chaine[$regle->montant];
                $j++;
            }

        }
        //dd([$montant*100 , $j]);
        return  [$montant*100 , $j] ;

    }

    public function snimBanque($path , $regle){
        $lines = $this->read_text($path);
        $error = false;
        $data_compte = collect();
        $pos = [22,10];
        if($regle->postions) $pos =  explode("," ,$regle->postions);
        $resultat = $this->get_montant_txt($path , $pos[0] , $pos[1] );
        $montant = $resultat[0];
        $rows = $resultat[1];
        //$regle = ReglesSalaire::find(6);
        $espace = explode(',',$regle->nbespace);
        $ordre = explode(',',$regle->ordre);
        $path_dest = public_path("move/".$regle->name_file. '.txt');
        //$path_dest = "C:\Users\848295\Desktop\\exel_file\\".$regle->name_file. '.txt';

        if($lines == null)
            return  "le fichier selectionnne ne contient pas d'information";
        else{
            $cle_rows = $regle->cle_entete.$this->entierVersChaineSixCaracteres($rows);
            $mont = $cle_rows.$this->get_0($montant);
            $tete =  str_replace("montant", $mont, $regle->entete) ;
            $tete =  str_replace("date", Carbon::now()->format('dmy'), $tete) ;
            File::put($path_dest, $tete."\n");
            $detaillCompte = null;
            $n = 0;
            //dd($regle->id);
            foreach($lines as $key => $ligne) {
                    $ecrire = "";
                    $ligne = $this->suprimerBOM($ligne);
                    $matricule =   substr($ligne, 0, 8);
                    $compte = Matricule::where('matricule',trim($matricule))
                                ->where('regles_salaire_id',$regle->id)->first();
                        if(!$compte){
                            $data_compte->push(trim($matricule));
                            $error = true;
                            //dd(trim($matricule));
                        }
                        if($compte){
                            //dd(count($lines));
                            $detaillCompte = Compte::where( 'ncp'  , $compte->compte)->first();
                            if($detaillCompte && !$error ){
                                $dtcomp = '00013'.$detaillCompte->age.$detaillCompte->ncp;
                                $ecrire ='2'.$this->get_sapce( (int) $espace[0] -strlen("2") );
                                $ecrire .="A".$this->get_sapce( (int) $espace[1] - strlen("A"));
                                $ecrire .='ABM'.$this->get_sapce( (int) $espace[2]- strlen('ABM'));
                                $ecrire .=trim($dtcomp).$this->get_sapce($espace[3]- strlen(trim($dtcomp)));
                                $sl = trim($detaillCompte->clc).$this->get_0( (float) substr($ligne , $pos[0] , $pos[1]) ).'VIREMENT';
                                $ecrire .=$sl.$this->get_sapce( (int) $espace[4]- strlen($sl));
                                $ecrire .=$regle->nom_virement;
                                File::append($path_dest, $ecrire."\n");
                                $n++;
                            }
                            else{
                                $error = true;
                                $data_compte->push($compte->compte);
                            }
                        }
                        // else{
                        //     $error = true;
                        //     if($error || $detaillCompte){
                        //         $data_compte->push($compte ? $compte->compte : $matricule);
                        //     }
                        // }
            }

        }
        //dd($data_compte);
        return  [$data_compte , ($montant/100) , $n]  ;
    }

    //  public function dowload_file($id){
    //     $regle = ReglesSalaire::find($id);
    //     return response()->download(public_path('move/'.$regle->name_file. '.txt'));
    // }

    public  function updateRejets(Request $request){
        $data = $request->validate([
            'compte' => 'required|array',
            'comptes_modifies' => 'required|array',
        ]);

         // mettre à jour les comptes
         foreach ($data['compte'] as $index => $compte) {
             $compteAModifier = $data['comptes_modifies'][$index] ?? null;
             if ($compteAModifier) {
                 // Mettre à jour le compte dans la base de données
                 $this->bulkSearchAndReplace($compte, $compteAModifier , $request->chemin_fichier);
             }
         }

         // download file
         return response()->download($request->chemin_fichier);

        // Traiter les données ici
    }

    public function bulkSearchAndReplace($compte, $compteAModifier, $filename)
    {
            // Charger le fichier, peu importe son extension
            //dd($filename);
            $spreadsheet = IOFactory::load($filename);
            $sheet = $spreadsheet->getActiveSheet();


            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();

            // Parcourir toutes les cellules
            for ($row = 1; $row <= $highestRow; $row++) {
                for ($col = 'A'; $col <= $highestColumn; $col++) {
                    $cellValue = $sheet->getCell($col . $row)->getValue();
                    //dd(trim($compte));
                    // Vérifier si la cellule contient le compte à modifier
                    if (trim($cellValue) === $compte) {
                        //dd($cellValue);
                        $sheet->setCellValue($col . $row, $compteAModifier);
                    }
                }
            }

            // Sauvegarder en XLSX (même si le fichier source était XLS)
            $writer = new Xlsx($spreadsheet);
            //dd($filename);
            $writer->save($filename);
              //  return 2;
            // dowload file
            //return response()->download($filename);
            // apres le return il mafiche une page vide
            //dd($filename);

        }


    private $requete = "select unique rpad('00013'||trim(a.age)||trim(a.ncp),26,' ') as dtcom, clc from prod.bkcom a where a.cfe='N' and a.ife='N' and a.ncp in (compte)";
    private $bkcom = "select g.* from (select unique a.age ,  a.ncp,  a.clc from prod.bkcom a where (a.cfe='N' and a.ife='N' and a.cpro in ('001','002','003','011','012','013','014','021','024' ,'121') and dev='929') or ncp = '90000001467') g where g.age!='06224'" ;

}
