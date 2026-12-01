<?php

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\TransaksiExportController;
use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use App\Models\User;
use Tests\TestCase;

class TransaksiExportControllerTest extends TestCase
{
    public function test_petugas_cannot_download_transaction_export(): void
    {
        $this->actingAs(new User(['role' => 'petugas']));

        $this->get(route('transaksi.export', ['format' => 'csv']))
            ->assertForbidden();
    }

    public function test_unknown_export_format_is_rejected_before_loading_transactions(): void
    {
        $this->actingAs(new User(['role' => 'owner']));

        $this->get(route('transaksi.export', ['format' => 'pdf']))
            ->assertSessionHasErrors('format');
    }

    public function test_owner_csv_export_returns_a_browser_file_download(): void
    {
        $this->actingAs(new User(['role' => 'owner']));

        $this->get(route('transaksi.export', ['format' => 'csv']))
            ->assertOk()
            ->assertDownload()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_export_row_contains_transaction_report_fields_and_sanitizes_text_values(): void
    {
        $transaksi = new Transaksi([
            'waktu_masuk' => '2026-12-01 08:15:00',
            'waktu_keluar' => '2026-12-01 10:15:00',
            'durasi_jam' => 2,
            'status' => 'selesai',
            'biaya_total' => '250.00',
        ]);
        $transaksi->setRelation('kendaraan', new Kendaraan(['plat_nomor' => '=1+1']));
        $transaksi->setRelation('areaParkir', new AreaParkir(['nama_area' => 'Area A']));

        $this->assertSame([
            "'=1+1",
            'Area A',
            '2026-12-01 08:15:00',
            '2026-12-01 10:15:00',
            2,
            'selesai',
            250.0,
        ], TransaksiExportController::mapRow($transaksi));
    }
}
