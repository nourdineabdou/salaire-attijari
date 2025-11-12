<x-layouts.main
    :title="'Integrer Salaire' . $institution->nom">
    <section>
        <div class="card">
            <div class="card-header">
            </div>
            <div class="card-body" id="save-form-container">
                <form action="{{ route('salaires.store', $institution->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                            <x-forms.input
                                class="col-md-12"
                                name="fichier"
                                type="file"
                                label="{{ __('Fichier') }}"
                                required
                            />
                        </div>
                </form>
                <div class="d-flex justify-content-between">
                    <x-buttons.save
                        {{-- onclick="saveForm({element: this})"  --}}
                        onclick="document.querySelector('#save-form-container form').submit()"
                        container="save-form-container"
                    />
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="card">
            <div class="card-header my-0">
                <h4 class="card-title">
                    {{ __('Résultat de l\'integration') }}
                </h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{-- message en gras --}}
                        <strong class="mt-3">{{ __('Intégration réussie !') }}</strong>
                        <ul class="list-group mb-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Nombre de lignes intégrées</span>
                                 {{-- augmenter la taille du badge --}}

                                 <span class="badge bg-primary rounded-pill fs-1 py-1 px-1">
                                    {{-- augmenter la taille du nombre --}}

                                    <strong class="fs-1">{{ session('success')['count'] ?? 0 }}</strong>
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Montant total</span>
                                <span class="badge bg-success rounded-pill fs-1 py-1 px-1">
                                    <strong class="fs-1">{{ number_format(session('success')['montant'] ?? 0, 2, ',', ' ') }} MRU</strong>
                                </span>
                            </li>
                        </ul>
                        <a href="{{ session('success')['fichier'] ?? '#' }}" class="btn btn-outline-warning">
                            <i class="fa fa-download"></i> Télécharger le fichier de sortie
                        </a>
                    </div>
                @elseif(session('errors'))
                    <form action="{{ route('comptes.rejets.update') }}" method="POST">
                        @csrf
                        <div class="alert alert-danger">
                            <h5 class="mb-3"><i class="fa fa-times-circle"></i> Intégration échouée</h5>
                            <p>Comptes rejetés (modifiez les comptes si besoin puis cliquez sur Enregistrer) :</p>
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Compte</th>
                                        <th>Compte à modifier</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(session('errors') as $i => $compte)
                                        <tr>
                                            <td>
                                                <input type="text" name="compte[]" class="form-control" value="{{ $compte['numero'] }}" required>
                                            </td>
                                            <td>
                                                <input type="text" name="comptes_modifies[]" class="form-control">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <input type="hidden" name="chemin_fichier" value="{{ session('cheminFichier') }}"/>
                            <div class="d-flex justify-content-end">
                                <button type="submit"
                                      target="_blank"
                                 class="btn btn-primary">
                                    <i class="fa fa-save"></i>
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="text-muted text-center">Aucun résultat à afficher pour le moment.</div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.main>
