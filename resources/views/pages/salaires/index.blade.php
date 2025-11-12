<x-layouts.main
    :title="$title"
    :actions="$actions"
>
    <section>
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ $title }}</h4>
            </div>
            <div class="card-body">
                <table
                    data-column="id,user,date,montant_Total,nbres_lignes,action"
                    data-url="{{ route('salaires.index',$institution->id) }}"
                    class="table responsive w-100"
                >
                    <thead>
                    <tr>
                        <th>#ID</th>
                        <th>{{ __('Rapporteur') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Montant total') }}</th>
                        <th>{{ __('Nombre de lignes') }}</th>
                        <th>{{ __('system.actions') }}</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
</x-layouts.main>

