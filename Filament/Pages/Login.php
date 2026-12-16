<?php

namespace App\Filament\Pages;

use App\Http\Responses\LoginResponse;
use App\Models\User;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Http\Livewire\Auth\Login as FilamentLogin;
use Illuminate\Validation\ValidationException;
use Phpsa\FilamentPasswordReveal\Password;

class Login extends FilamentLogin
{
    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect('/properties/create');
        }

        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            TextInput::make('username')
                ->label(__('Username'))
                ->required()
                ->autofocus()
                ->autocomplete(),
            // TextInput::make('password')
            //     ->label(__('filament::login.fields.password.label'))
            //     ->password()
            //     ->required(),
            Password::make('password')->required(),
            Checkbox::make('remember')
                ->label(__('filament::login.fields.remember.label')),
        ];
    }

    public function authenticate(): ?LoginResponse
    {

        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            throw ValidationException::withMessages([
                'username' => __('filament::login.messages.throttled', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]),
            ]);
        }

        $data = $this->form->getState();
        $user = User::where('username', $data['username'])->first();
        $role = '';
        if ($user) {
            $role = $user->role->name;
        }

        if ($role != 'admin' || ! Filament::auth()->attempt([
            'username' => $data['username'],
            'password' => $data['password'],
        ], $data['remember'])) {
            throw ValidationException::withMessages([
                'username' => __('filament::login.messages.failed'),
            ]);
        }

        session()->regenerate();

        return app(LoginResponse::class);
    }
}
