<?php

namespace App\Filament\Resources\Transaksis\Tables;

use App\Models\Transaksi;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TransaksisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kendaraan.plat_nomor')
                    ->label('Plat Nomor'),

                TextColumn::make('areaParkir.nama_area')
                    ->label('Area'),

                TextColumn::make('waktu_masuk')
                    ->dateTime(),

                TextColumn::make('waktu_keluar')
                    ->dateTime()
                    ->placeholder('Belum keluar'),

                TextColumn::make('durasi_jam')
                    ->numeric()
                    ->placeholder('-'),

                TextColumn::make('status')
                    ->badge(),

                TextColumn::make('biaya_total')
                    ->numeric(decimalPlaces: 2)
                    ->placeholder('Belum dihitung'),
            ])
            ->headerActions([
                Action::make('exportCsv')
                    ->label('Unduh CSV')
                    ->url(fn (HasTable $livewire): string => self::exportUrl($livewire, 'csv'))
                    ->openUrlInNewTab()
                    ->authorize(fn (): bool => auth()->user()?->isOwner() ?? false)
                    ->visible(fn (): bool => auth()->user()?->isOwner() ?? false),
                Action::make('exportXlsx')
                    ->label('Unduh XLSX')
                    ->url(fn (HasTable $livewire): string => self::exportUrl($livewire, 'xlsx'))
                    ->openUrlInNewTab()
                    ->authorize(fn (): bool => auth()->user()?->isOwner() ?? false)
                    ->visible(fn (): bool => auth()->user()?->isOwner() ?? false),
            ])
            ->filters([
                TrashedFilter::make(),
                Filter::make('periode_checkout')
                    ->label('Rekap berdasarkan tanggal keluar')
                    ->schema([
                        DatePicker::make('tanggal_mulai')
                            ->label('Dari tanggal')
                            ->required(),
                        DatePicker::make('tanggal_akhir')
                            ->label('Sampai tanggal')
                            ->required(),
                    ])
                    ->visible(fn (): bool => auth()->user()?->isOwner() ?? false)
                    ->query(function (Builder $query, array $data): Builder {
                        $tanggalMulai = $data['tanggal_mulai'] ?? null;
                        $tanggalAkhir = $data['tanggal_akhir'] ?? null;

                        if (blank($tanggalMulai) || blank($tanggalAkhir)) {
                            return $query;
                        }

                        return $query
                            ->where('status', 'selesai')
                            ->whereNotNull('waktu_keluar')
                            ->where('waktu_keluar', '>=', Carbon::parse($tanggalMulai)->startOfDay()) // 00:00:00
                            ->where('waktu_keluar', '<',
                                Carbon::parse($tanggalAkhir)->addDay()->startOfDay()); // 00:00:00 of the next day
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('checkout')
                    ->label('Check-out')
                    ->requiresConfirmation()
                    ->authorize(fn (): bool => auth()->user()?->isPetugas() ?? false)
                    ->visible(fn (Transaksi $record): bool => (auth()->user()?->isPetugas() ?? false) && $record->status === 'aktif'
                    )
                    ->action(function (Transaksi $record): void {
                        $waktuKeluar = now();
                        $durasiJam = max(
                            1,
                            (int) ceil($record->waktu_masuk->diffInSeconds($waktuKeluar) / 3600),
                        );

                        $record->update([
                            'waktu_keluar' => $waktuKeluar,
                            'durasi_jam' => $durasiJam,
                            'biaya_total' => $durasiJam * (float) $record->tarif_per_jam,
                            'status' => 'selesai',
                        ]);
                    }),
                Action::make('cetakStruk')
                    ->label('Cetak Struk')
                    ->authorize(fn (): bool => auth()->user()?->isPetugas() ?? false)
                    ->visible(fn (): bool => auth()->user()?->isPetugas() ?? false)
                    ->url(fn (Transaksi $record): string => route(
                        'transaksi.struk',
                        ['transaksi' => $record]
                    ))
                    ->openUrlInNewTab(),
            ]);
    }

    private static function exportUrl(HasTable $livewire, string $format): string
    {
        $period = $livewire->getTableFilterState('periode_checkout') ?? [];

        return route('transaksi.export', [
            'format' => $format,
            'tanggal_mulai' => $period['tanggal_mulai'] ?? null,
            'tanggal_akhir' => $period['tanggal_akhir'] ?? null,
            'trashed' => $livewire->getTableFilterState('trashed')['value'] ?? null,
        ]);
    }
}
