<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header
        title="Acceso al Panel"
        description="Ingresa tus credenciales para gestionar el catálogo y diseño de MOBEL"
    />

    <!-- Estado de Sesión -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="login" class="flex flex-col gap-5">
        <!-- Correo Electrónico -->
        <flux:input
            wire:model="email"
            label="Correo electrónico"
            type="email"
            name="email"
            required
            autofocus
            autocomplete="email"
            placeholder="admin@mobel.ec"
        />

        <!-- Contraseña -->
        <div class="relative flex flex-col gap-1.5">
            <div class="mobel-field-header">
                <label class="mobel-field-label" for="login-password">Contraseña</label>
                @if (Route::has('password.request'))
                    <x-text-link class="mobel-auth-link" href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </x-text-link>
                @endif
            </div>

            <flux:input
                id="login-password"
                wire:model="password"
                type="password"
                name="password"
                required
                viewable
                autocomplete="current-password"
                placeholder="Ingresa tu contraseña"
            />
        </div>

        <!-- Recordar Sesión -->
        <flux:checkbox wire:model="remember" label="Mantener sesión iniciada" />

        <div class="pt-1">
            <flux:button variant="primary" type="submit" class="w-full mobel-submit-btn">
                Iniciar Sesión
            </flux:button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="mobel-auth-switch">
            ¿No tienes una cuenta?
            <x-text-link class="mobel-auth-link" href="{{ route('register') }}">Crear cuenta</x-text-link>
        </div>
    @endif
</div>
