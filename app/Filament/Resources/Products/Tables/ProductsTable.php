<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->imageHeight(48)
                    ->getStateUsing(function (Product $record): ?string {
                        foreach (['image', 'cutout_image'] as $attr) {
                            $v = $record->getAttribute($attr);
                            if (blank($v)) {
                                continue;
                            }
                            if (is_string($v) && str_starts_with(trim($v), '[')) {
                                $decoded = json_decode($v, true);
                                if (is_array($decoded)) {
                                    $first = $decoded[0] ?? null;
                                    if (filled($first)) {
                                        $v = $first;
                                    }
                                }
                            }
                            $v = (string) $v;
                            if (filter_var($v, FILTER_VALIDATE_URL)) {
                                return $v;
                            }

                            return ltrim($v, '/');
                        }

                        return null;
                    }),
                TextColumn::make('name')->label('Nom')->searchable(),
                TextColumn::make('category.name')->label('Catégorie'),
                TextColumn::make('price')->label('Prix'),
                TextColumn::make('created_at')->label('Créé le')->dateTime('d/m/Y H:i'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
