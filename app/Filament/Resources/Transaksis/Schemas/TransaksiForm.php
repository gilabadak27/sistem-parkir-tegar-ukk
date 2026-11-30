<?php

namespace App\Filament\Resources\Transaksis\Schemas;

use App\Models\AreaParkir;
use App\Models\Kendaraan;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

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
                    ->live()
                    ->afterStateUpdated(fn (Set $set) => $set('area_parkir_id', null))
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
                    ->label('Area parkir')
                    ->options(fn (Get $get): array => AreaParkir::query()
                        ->where('jenis_kendaraan_id', Kendaraan::query()
                            ->whereKey($get('kendaraan_id'))
                            ->value('jenis_kendaraan_id'))
                        ->orderBy('nama_area')
                        ->pluck('nama_area', 'id')
                        ->all())
                    ->disabled(fn (Get $get): bool => blank($get('kendaraan_id')))
                    ->required()
                    ->rules(fn (Get $get): array => filled($get('kendaraan_id'))
                        ? [Rule::exists('area_parkirs', 'id')
                            ->where('jenis_kendaraan_id', Kendaraan::query()
                                ->whereKey($get('kendaraan_id'))
                                ->value('jenis_kendaraan_id'))
                            ->whereNull('deleted_at')]
                        : []),
            ]);
    }
}
