<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('site_name')
                    ->required()
                    ->default('Grifería Viena'),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('whatsapp'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('address'),
                TextInput::make('logo'),
                TextInput::make('home_banner'),
                TextInput::make('about_banner'),
                TextInput::make('contact_banner'),
                TextInput::make('catalogo_banner'),
                TextInput::make('services_banner'),
                TextInput::make('brands_banner'),
                TextInput::make('facebook_url')
                    ->url(),
                TextInput::make('instagram_url')
                    ->url(),
                TextInput::make('youtube_url')
                    ->url(),
                TextInput::make('tiktok_url')
                    ->url(),
            ]);
    }
}
