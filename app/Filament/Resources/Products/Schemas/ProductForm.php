<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nom du produit')
                ->required()
                ->maxLength(255),

            TextInput::make('price')
                ->label('Prix (DT)')
                ->numeric()
                ->required(),

            Textarea::make('description')
                ->label('Description')
                ->rows(4)
                ->columnSpanFull(),

            // ✅ Image normale (pour la boutique)
            FileUpload::make('image')
                ->label('Image produit (normale)')
                ->disk('public')
                ->directory('products')
                ->image()
                ->imageEditor()
                ->required(),

            // ✅ Cutout PNG (fond transparent) pour la visualisation IA
            FileUpload::make('cutout_image')
                ->label('Image cutout PNG (fond transparent)')
                ->disk('public')
                ->directory('products_cutouts')
                ->image()
                ->imageEditor()
                ->helperText('Upload un PNG avec fond transparent (recommandé pour un rendu IA pro).')
                ->required(),
        ]);
    }
}
