<x-modal-header-body
    :title="__('matricules.create')"
>
    <div id="create-matricule-form">
        <form
            action="{{ route('matricules.store') }}"
            method="POST"
            id="create-matricule-form"
            class="form"
        >
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <x-forms.select
                        class="col-md-12"
                        label="Institution"
                        name="institution_id"
                        :options="$institutions"
                        required="required"
                        value="{{ old('institution_id') }}"
                        labelField="nom"
                    />
                {{-- matricule --}}
                <div class="col-md-12">
                    <x-forms.input
                        name="matricule"
                        type="text"
                        label="{{ __('matricules.matricule') }}"
                        required
                        value="{{ old('matricule') }}"
                    />
                    <x-forms.input
                        name="compte"
                        type="text"
                        label="{{ __('matricules.compte') }}"
                        required
                        value="{{ old('compte') }}"
                    />

            </div>
            <x-buttons.save
                container="create-matricule-form"
                onclick="saveForm({ element: this  })"
            />
        </form>
    </div>
</x-modal-header-body>
