<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nom')
                ->required()
                ->maxLength(255),

            Textarea::make('description')
                ->label('Description')
                ->rows(6),

            TextInput::make('price')
                ->label('Prix')
                ->numeric()
                ->required(),

            Select::make('category_id')
                ->label('Catégorie')
                ->relationship('category', 'name')
                ->searchable()
                ->required(),

            FileUpload::make('image')
                ->label('Image produit (normale)')
                ->disk('public')
                ->directory('products')
                ->image()
                ->imageEditor()
                ->required(),

            // ✅ هذا هو اللي ناقصك
            FileUpload::make('cutout_image')
                ->label('Image cutout PNG (fond transparent)')
                ->disk('public')
                ->directory('products_cutouts')
                ->image()
                ->imageEditor()
                ->helperText('Upload un PNG avec fond transparent (remove.bg / Photoshop).')
                ->nullable(),

            KeyValue::make('characteristics')
                ->label('Caractéristiques (clé/valeur)')
                ->keyLabel('Clé')
                ->valueLabel('Valeur')
                ->addActionLabel('Add row')
                ->columnSpanFull()
                ->nullable(),
        ]);
    }
}
