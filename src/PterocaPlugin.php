<?php

namespace Pteroca\PelicanAddon;

use App\Contracts\Plugins\HasPluginSettings;
use App\Traits\EnvironmentWriterTrait;
use Filament\Contracts\Plugin;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Panel;

class PterocaPlugin implements HasPluginSettings, Plugin
{
    use EnvironmentWriterTrait;

    public function getId(): string
    {
        return 'pteroca';
    }

    public function register(Panel $panel): void {}

    public function boot(Panel $panel): void {}

    public function getSettingsFormData(): array
    {
        return ['sso_secret' => config('pteroca.sso_secret')];
    }

    public function getSettingsForm(): array
    {
        return [
            TextInput::make('sso_secret')
                ->label('SSO secret')
                ->helperText('Paste the same value into the panel settings of PteroCA.')
                ->password()
                ->revealable()
                ->minLength(32),
        ];
    }

    public function saveSettings(array $data): void
    {
        $this->writeToEnvironment(['PTEROCA_SSO_SECRET' => (string) $data['sso_secret']]);

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}
