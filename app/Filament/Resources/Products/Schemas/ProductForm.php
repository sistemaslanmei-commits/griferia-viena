<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                Select::make('brand_id')
                    ->relationship('brand', 'name'),
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('sku')
                    ->label('SKU')
                    ->required(),
                Textarea::make('short_description')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->columnSpanFull(),
                KeyValue::make('technical_specifications')
                    ->label('Especificaciones técnicas')
                    ->keyLabel('Propiedad (ej. Material)')
                    ->valueLabel('Valor (ej. Bronce cromado)')
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Imagen principal')
                    ->image()
                    ->directory('products')
                    ->imageEditor(),
                FileUpload::make('images')
                    ->label('Galería de imágenes')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->directory('products/gallery'),
                FileUpload::make('datasheet')
                    ->label('Ficha técnica / Plano (PDF)')
                    ->acceptedFileTypes(['application/pdf'])
                    ->directory('products/datasheets')
                    ->maxSize(10240),
                Toggle::make('is_featured')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}