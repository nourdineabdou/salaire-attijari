<x-layouts.main
    :title="$title"
    :actions="$actions"
>
    <div class="card datatable-container">
        <div class="card-header">
            <div class="row">
                <x-forms.select
                    class="col"
                    label="Institutions"
                    :options="$institutions"
                    data-filter="institution"
                    labelField="nom"
                    data-filter="institution_filter"
                />

            </div>
        </div>
        <div class="card-body">
                <table
                    class="table table-striped table-bordered w-100"
                    data-url="{{ route('matricules.index') }}"
                    data-column='institution,matricule,compte,action'>
                        <thead>
                        <tr>
                            <td>{{ __("matricules.institution") }}</td>
                            <td>{{ __("matricules.matricule") }}</td>
                            <td>{{ __("matricules.compte") }}</td>
                            <td>{{ __("system.action") }}</td>
                        </tr>
                        </thead>
                    <tbody>
                    </tbody>
                </table>
        </div>
    </div>
</x-layouts.main>
