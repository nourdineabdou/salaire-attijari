<?php

namespace App\Http\Controllers;
use App\Models\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// matricule
use App\Models\Matricule;
use App\Models\ReglesSalaire;

class MatriculeController extends Controller
{
      // index
      public function index()
      {
          if (request()->ajax()) {
                $institution = request('filters.institution_filter') ? request('filters.institution_filter') : null;
                $query = Matricule::query();
                    if ($institution) {
                        $query->where('regles_salaire_id', $institution);
                    }
              return datatables()->of($query)
                    ->addColumn('institution', function ($matricule) {
                        return $matricule->reglesSalaire->nom;
                    })
                  ->addColumn('action', function ($matricule) {
                      $actions = [
                          [
                              'label' => 'Modifier matricule',
                              'onclick' => 'openInModal({ link: \'' . route('matricules.edit', $matricule->id) . '\', size: \'lg\' })',
                              'permission' => true
                          ],
                          [
                              'label' => 'Supprimer matricule',
                              'onclick' => 'confirmDelete(\'' . route('matricules.destroy', $matricule->id) . '\')',
                              'permission' =>true
                          ],
                      ];
                      return view('components.buttons.action', compact('actions'));
                  })
                  ->rawColumns(['action'])
                  ->make(true);
          }

          $institutions = ReglesSalaire::all();
          return view('pages.matricules.index', [
                'institutions' => $institutions,
              'actions' => [
                  [
                      'label' => __('matricules.create'),
                      'onclick' => 'openInModal({ link: \'' . route('matricules.create') . '\', size: \'lg\' })',
                      'permission' => true
                  ]
              ],
              'title' => __('matricules.list'),
          ]);
      }





      // create
      public function create()
      {
            $institutions = ReglesSalaire::all();
          return view('pages.matricules.create' , compact('institutions'));
      }

      // store
      public function store(Request $request)
      {

          $this->extracted($request);
          if (Matricule::where('matricule', $request->matricule)->where('regles_salaire_id', $request->institution_id)->exists()) {
              return response()->json([
                  'success' => false,
                  'message' => 'Ce matricule existe déjà pour cette institution.'
              ], 422);

          }

          try {
              DB::beginTransaction();
              $matricule = Matricule::create([
                'matricule' => $request->matricule,
                'regles_salaire_id' => $request->institution_id,
                'compte' => $request->compte,
              ]);
              DB::commit();
              return response()->json([
                  'success' => true,
                  'message' => 'Matricule creer  avec succès.'
              ]);
          } catch (\Exception $e) {
                DB::rollBack();
                \Log::error($e);
              return response()->json([
                  'success' => false,
                  'message' => 'Erreur lors de la création de la caisse. '.$e->getMessage()
              ], 500);
          }
      }
      // edit
      public function edit(Matricule $matricule)
      {
          $institutions = ReglesSalaire::all();
          return view('pages.matricules.edit' , compact('institutions','matricule'));
      }

      public function update(Request $request, Matricule $matricule)
      {
        ///dd($request->all());
          $this->extracted($request);
          $matricule->update([
              'matricule' => $request->matricule,
              'regles_salaire_id' => $request->institution_id,
              'compte' => $request->compte,
          ]);
          return response()->json([
              'success' => true,
              'message' => 'Matricule mis à jour avec succès.'
          ]);
      }

      // destroy
      public function destroy(Matricule $matricule)
      {
          $matricule->delete();
          return response()->json([
              'success' => true,
              'message' => 'Matricule supprimé avec succès.'
          ]);
      }

      /**
       * @param Request $request
       * @return void
       */
      public function extracted(Request $request): void
      {
          $request->validate([
              //'user' => 'required',
              'matricule' => 'required',
              'institution_id' => 'required',
              'compte' => ['required', 'digits:11']
          ]);
      }
}
