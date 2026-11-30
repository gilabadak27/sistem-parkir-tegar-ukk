<?php

namespace App\Filament\Resources\AreaParkirs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AreaParkirForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_area')
                    ->unique()
                    ->required(),
                Select::make('jenis_kendaraan_id')
                    ->relationship('jenisKendaraan', 'nama_jenis')
                    ->label('Jenis kendaraan')
                    ->required(),
                TextInput::make('kapasitas')
                    ->integer()
                    ->minValue(1)
                    ->required(),
            ]);
    }
}
