<x-modal-header-body
    :title="__('matricules.edit')"
>
    <div id="edit-matricule-form">
        <form
            action="{{ route('matricules.update', $matricule) }}"
            method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <x-forms.input
                    class="col-md-12"
                    label="matricule"
                    name="matricule"
                    required="required"
                    :value="$matricule->matricule"
                />
                <x-forms.select
                    class="col-md-12"
                    label="institution"
                    name="institution_id"
                    :options="$institutions"
                    required="required"
                    labelField="nom"
                    :value="$matricule->regles_salaire_id"
                />
                <x-forms.input
                    class="col-md-12"
                    label="compte"
                    name="compte"
                    required="required"
                    :value="$matricule->compte"
                />
            </div>
            <x-buttons.save
                container="edit-matricule-form"
                onclick="saveForm({ element: this })"
            />
        </form>
    </div>
</x-modal-header-body>

