<?php

namespace App\Filament\Pages;

use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Auth\Pages\Login as FilamentLogin;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class Login extends FilamentLogin
{
    /**
     * Log temporary credential-check outcomes without writing secrets to logs.
     */
    protected function getCredentialsFromFormData(#[\SensitiveParameter] array $data): array
    {
        $user = User::query()->where('username', $data['username'])->first();
        $passwordMatches = $user !== null && Hash::check($data['password'], $user->getAuthPassword());

        Log::notice('Temporary Filament login credential diagnostic', [
            'user_found' => $user !== null,
            'user_id' => $user?->getKey(),
            'password_hash_matches' => $passwordMatches,
            'admin_role_matches' => $user?->role?->name === 'admin',
        ]);

        return [
            'username' => $data['username'],
            'password' => $data['password'],
        ];
    }

    /**
     * Log whether Filament returned a login response or rejected the attempt.
     */
    public function authenticate(): ?LoginResponse
    {
        try {
            $response = parent::authenticate();

            Log::notice('Temporary Filament login result', [
                'result' => $response === null ? 'no_response' : 'login_response_returned',
            ]);

            return $response;
        } catch (ValidationException $exception) {
            Log::warning('Temporary Filament login result', [
                'result' => 'validation_rejected',
                'error_fields' => array_keys($exception->errors()),
            ]);

            throw $exception;
        } catch (\Throwable $exception) {
            Log::error('Temporary Filament login result', [
                'result' => 'server_exception',
                'exception' => $exception::class,
            ]);

            throw $exception;
        }
    }

    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->to('/admin/properties/create');

            return;
        }

        parent::mount();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('username')
                ->label(__('Username'))
                ->required()
                ->autofocus()
                ->autocomplete('username'),
            TextInput::make('password')
                ->label(__('filament-panels::auth/pages/login.form.password.label'))
                ->password()
                ->revealable()
                ->required()
                ->autocomplete('current-password'),
            Checkbox::make('remember')
                ->label(__('filament-panels::auth/pages/login.form.remember.label')),
        ]);
    }

    protected function isUserAllowedToAccessPanel(Authenticatable $user): bool
    {
        return parent::isUserAllowedToAccessPanel($user)
            && ($user->role?->name === 'admin');
    }
}
