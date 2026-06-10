<?php

namespace App\Filament\Resources\Movimentos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;


class MovimentoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('quantidade')
                    ->required()
                    ->numeric(),
                Select::make('produto-id')
                    ->required()
                    ->label('Produto')
                    ->relationship('produto', 'nome'),
                Select::make('tipo')
                    ->options(['entrada' => 'Entrada', 'saida' => 'Saida'])
                    ->required(),
            ]);
    }
}
