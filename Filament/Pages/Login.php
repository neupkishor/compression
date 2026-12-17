<?php

namespace App\Filament\Pages;

use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Auth\Pages\Login as FilamentLogin;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Auth\Authenticatable;

class Login extends FilamentLogin
{
    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->to('/admin/properties/create');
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

    protected function getCredentialsFromFormData(#[\SensitiveParameter] array $data): array
    {
        return [
            'username' => $data['username'],
            'password' => $data['password'],
        ];
    }

    protected function isUserAllowedToAccessPanel(Authenticatable $user): bool
    {
        return parent::isUserAllowedToAccessPanel($user)
            && ($user->role?->name === 'admin');
    }
}
