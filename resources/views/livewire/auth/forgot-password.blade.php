<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('A reset link will be sent if the account exists.'));
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Recuperar Contraseña" description="Ingresa tu correo y te enviaremos un enlace para restablecer tu acceso" />

    <!-- Estado de Sesión -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-5">
        <!-- Correo Electrónico -->
        <flux:input wire:model="email" label="Correo electrónico" type="email" name="email" required autofocus placeholder="admin@mobel.ec" />

        <flux:button variant="primary" type="submit" class="w-full mobel-submit-btn">Enviar Enlace de Recuperación</flux:button>
    </form>

    <div class="mobel-auth-switch">
        ¿Recordaste tu acceso?
        <x-text-link class="mobel-auth-link" href="{{ route('login') }}">Volver al inicio de sesión</x-text-link>
    </div>
</div>
