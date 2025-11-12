<x-modal-header-body>
    <x-slot name="title">
        {{ __('Changer le mot de passe') }}
    </x-slot>
    {{-- change password form --}}
    <div>
        <form action="{{ route('users.update-password', $user->id) }}" method="post">
            @csrf
            @method('PUT')
            <x-forms.input :label="__('Mot de passe actuel')" name="current_password" type="password"/>
            <x-forms.input :label="__('Nouveau mot de passe')" name="new_password" type="password"/>
            <x-forms.input :label="__('Confirmer le nouveau mot de passe')" name="new_password_confirmation" type="password"/>
            <x-buttons.save
                container="changePasswordForm"
                onclick="saveForm({ element: this })"
            />
        </form>
    </div>
</x-modal-header-body>
