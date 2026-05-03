<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('N° Commande')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(query: fn ($query, string $direction) => $query->orderBy('last_name', $direction)),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('items_count')
                    ->label('Articles')
                    ->badge()
                    ->alignCenter(),

                TextColumn::make('total')
                    ->label('Total')
                    ->suffix(' DT')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'email_failed' => 'danger',
                        default => 'success',
                    }),

                TextColumn::make('placed_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('items_summary')
                    ->label('Détails')
                    ->wrap()
                    ->limit(90)
                    ->tooltip(fn ($record): string => $record->items_summary)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'nouvelle' => 'Nouvelle',
                        'email_failed' => 'Email échoué',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([]);
    }
}
