<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('site_name')
                    ->label('Nombre del sitio')
                    ->required()
                    ->default('Grifería Viena'),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->tel(),
                TextInput::make('whatsapp')
                    ->label('WhatsApp'),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->email(),
                TextInput::make('address')
                    ->label('Dirección'),

                FileUpload::make('logo')
                    ->label('Logo')
                    ->image()
                    ->directory('settings'),

                FileUpload::make('home_banners')
                    ->label('Carrusel principal (Inicio - hasta 4 imágenes)')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->maxFiles(4)
                    ->directory('settings/banners'),

                FileUpload::make('home_banner')
                    ->label('Banner de respaldo (Inicio)')
                    ->image()
                    ->directory('settings/banners'),
                FileUpload::make('about_banner')
                    ->label('Banner Nosotros')
                    ->image()
                    ->directory('settings/banners'),
                FileUpload::make('contact_banner')
                    ->label('Banner Contacto')
                    ->image()
                    ->directory('settings/banners'),
                FileUpload::make('catalogo_banner')
                    ->label('Banner Catálogo')
                    ->image()
                    ->directory('settings/banners'),
                FileUpload::make('services_banner')
                    ->label('Banner Servicios')
                    ->image()
                    ->directory('settings/banners'),
                FileUpload::make('brands_banner')
                    ->label('Banner Marcas')
                    ->image()
                    ->directory('settings/banners'),

                TextInput::make('facebook_url')
                    ->label('Facebook')
                    ->url(),
                TextInput::make('instagram_url')
                    ->label('Instagram')
                    ->url(),
                TextInput::make('youtube_url')
                    ->label('YouTube')
                    ->url(),
                TextInput::make('tiktok_url')
                    ->label('TikTok')
                    ->url(),
            ]);
    }
}