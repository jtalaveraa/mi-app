<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Hemos enviado un código de verificación a tu correo electrónico. Por favor, ingrésalo abajo.') }}
    </div>

    <form method="POST" action="{{ route('verify.store') }}">
        @csrf

        <div>
            <x-input-label for="code" :value="__('Código de Verificación')" />
            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" required autofocus
                autocomplete="off" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Verificar y Entrar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>