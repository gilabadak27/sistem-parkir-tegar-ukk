<?php

namespace App\Filament\Resources\AreaParkirs\Tables;

use App\Models\AreaParkir;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AreaParkirsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_area')
                    ->searchable(),
                TextColumn::make('jenisKendaraan.nama_jenis')
                    ->label('Jenis kendaraan')
                    ->placeholder('Belum ditentukan'),
                TextColumn::make('kapasitas')
                    ->searchable()
                    ->state(function (AreaParkir $record): string {
                        $terisi = $record->transaksi()
                            ->where('status', 'aktif')
                            ->count();
                        $tersedia = max(0, $record->kapasitas - $terisi);

                        return "{$terisi} terisi / {$record->kapasitas} total ({$tersedia} tersedia)";
                    }),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
