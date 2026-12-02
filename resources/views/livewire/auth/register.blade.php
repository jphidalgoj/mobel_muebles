<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Crear Cuenta" description="Completa los datos para registrar un nuevo usuario administrador" />

    <!-- Estado de Sesión -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-5">
        <!-- Nombre -->
        <flux:input wire:model="name" id="name" label="Nombre completo" type="text" name="name" required autofocus autocomplete="name" placeholder="Nombre y apellido" />

        <!-- Correo Electrónico -->
        <flux:input wire:model="email" id="email" label="Correo electrónico" type="email" name="email" required autocomplete="email" placeholder="admin@mobel.ec" />

        <!-- Contraseña -->
        <flux:input
            wire:model="password"
            id="password"
            label="Contraseña"
            type="password"
            name="password"
            required
            viewable
            autocomplete="new-password"
            placeholder="Mínimo 8 caracteres"
        />

        <!-- Confirmar Contraseña -->
        <flux:input
            wire:model="password_confirmation"
            id="password_confirmation"
            label="Confirmar contraseña"
            type="password"
            name="password_confirmation"
            required
            viewable
            autocomplete="new-password"
            placeholder="Repite la contraseña"
        />

        <div class="pt-1">
            <flux:button type="submit" variant="primary" class="w-full mobel-submit-btn">
                Registrar Cuenta
            </flux:button>
        </div>
    </form>

    <div class="mobel-auth-switch">
        ¿Ya tienes una cuenta?
        <x-text-link class="mobel-auth-link" href="{{ route('login') }}">Iniciar sesión</x-text-link>
    </div>
</div>
