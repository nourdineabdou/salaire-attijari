<x-modal-header-body>
    <x-slot name="title">
        {{ __('Information utilisateur') }}
    </x-slot>
    <div>
        <p><strong>{{ __('Nom') }}:</strong> {{ $user->name }}</p>
        <p><strong>{{ __('Email') }}:</strong> {{ $user->email }}</p>
    </div>
</x-modal-header-body>
