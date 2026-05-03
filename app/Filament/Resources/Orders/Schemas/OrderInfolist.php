<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('order_number')
                    ->label('N° Commande'),
                TextEntry::make('status')
                    ->label('Statut')
                    ->badge(),
                TextEntry::make('customer_name')
                    ->label('Client'),
                TextEntry::make('email')
                    ->label('Email'),
                TextEntry::make('phone')
                    ->label('Téléphone'),
                TextEntry::make('address')
                    ->label('Adresse'),
                TextEntry::make('total')
                    ->label('Total')
                    ->suffix(' DT'),
                TextEntry::make('placed_at')
                    ->label('Date de commande')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('items_summary')
                    ->label('Détails des articles')
                    ->columnSpanFull(),
            ]);
    }
}
