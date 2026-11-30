<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use App\Models\Kendaraan;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransaksiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kendaraan_id')
                    ->relationship('kendaraan', 'plat_nomor')
                    ->label('Kendaraan')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        Select::make('jenis_kendaraan_id')
                            ->relationship('jenisKendaraan', 'nama_jenis')
                            ->label('Jenis kendaraan')
                            ->required(),
                        TextInput::make('plat_nomor')
                            ->label('Plat nomor')
                            ->unique(table: Kendaraan::class, column: 'plat_nomor')
                            ->required(),
                        TextInput::make('merk')
                            ->label('Merek')
                            ->required(),
                        TextInput::make('tipe')
                            ->label('Tipe')
                            ->required(),
                        TextInput::make('warna')
                            ->label('Warna')
                            ->required(),
                    ])
                    ->createOptionAction(fn (Action $action): Action => $action
                        ->label('Tambah kendaraan')
                        ->authorize(fn (): bool => auth()->user()?->isPetugas() ?? false)),

                Select::make('area_parkir_id')
                    ->relationship('areaParkir', 'nama_area')
                    ->label('Area parkir')
                    ->required(),
            ]);
    }
}
