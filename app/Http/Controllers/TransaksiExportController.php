<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransaksiExportController extends Controller
{
    private const HEADERS = [
        'Plat Nomor',
        'Area',
        'Waktu Masuk',
        'Waktu Keluar',
        'Durasi (Jam)',
        'Status',
        'Biaya Total',
    ];

    public function __invoke(Request $request): StreamedResponse|BinaryFileResponse
    {
        abort_unless($request->user()?->isOwner() ?? false, 403);

        $filters = $request->validate([
            'format' => ['required', Rule::in(['csv', 'xlsx'])],
            'tanggal_mulai' => ['nullable', 'date', 'required_with:tanggal_akhir'],
            'tanggal_akhir' => ['nullable', 'date', 'required_with:tanggal_mulai', 'after_or_equal:tanggal_mulai'],
            'trashed' => ['nullable', Rule::in(['0', '1'])],
        ]);

        $query = $this->transactionsQuery($filters);
        $filename = 'laporan-transaksi-'.now()->format('Ymd-His').'.'.$filters['format'];

        if ($filters['format'] === 'csv') {
            return $this->downloadCsv($query, $filename);
        }

        return $this->downloadXlsx($query, $filename);
    }

    /**
     * @param  array{format: string, tanggal_mulai?: string|null, tanggal_akhir?: string|null}  $filters
     * @return Builder<Transaksi>
     */
    private function transactionsQuery(array $filters): Builder
    {
        $query = Transaksi::query()
            ->with(['kendaraan', 'areaParkir'])
            ->orderBy('id');

        if (($filters['trashed'] ?? null) === '1') {
            $query->withTrashed();
        } elseif (($filters['trashed'] ?? null) === '0') {
            $query->onlyTrashed();
        }

        if (filled($filters['tanggal_mulai'] ?? null) && filled($filters['tanggal_akhir'] ?? null)) {
            $query
                ->where('status', 'selesai')
                ->whereNotNull('waktu_keluar')
                ->where('waktu_keluar', '>=', Carbon::parse($filters['tanggal_mulai'])->startOfDay())
                ->where('waktu_keluar', '<', Carbon::parse($filters['tanggal_akhir'])->addDay()->startOfDay());
        }

        return $query;
    }

    private function downloadCsv(Builder $query, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($query): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new RuntimeException('Unable to open the CSV download stream.');
            }

            try {
                if (fwrite($stream, "\xEF\xBB\xBF") === false) {
                    throw new RuntimeException('Unable to write the CSV download.');
                }

                if (fputcsv($stream, self::HEADERS, ',', '"', '') === false) {
                    throw new RuntimeException('Unable to write the CSV header.');
                }

                foreach ($query->lazy(500) as $transaksi) {
                    if (fputcsv($stream, self::mapRow($transaksi), ',', '"', '') === false) {
                        throw new RuntimeException('Unable to write a transaction row to the CSV file.');
                    }
                }
            } finally {
                fclose($stream);
            }
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function downloadXlsx(Builder $query, string $filename): BinaryFileResponse
    {
        $temporaryFilePath = tempnam(sys_get_temp_dir(), 'transaction-export-');

        if ($temporaryFilePath === false) {
            throw new RuntimeException('Unable to create a temporary XLSX file.');
        }

        $writer = new XlsxWriter;
        $writerIsOpen = false;
        $shouldDeleteTemporaryFile = true;

        try {
            $writer->openToFile($temporaryFilePath);
            $writerIsOpen = true;
            $writer->addRow(Row::fromValues(self::HEADERS));

            foreach ($query->lazy(500) as $transaksi) {
                $writer->addRow(Row::fromValues(self::mapRow($transaksi)));
            }

            $writer->close();
            $writerIsOpen = false;

            $response = response()->download($temporaryFilePath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
            $response->deleteFileAfterSend(true);
            $shouldDeleteTemporaryFile = false;

            return $response;
        } finally {
            if ($writerIsOpen) {
                $writer->close();
            }

            if ($shouldDeleteTemporaryFile && is_file($temporaryFilePath) && ! unlink($temporaryFilePath)) {
                throw new RuntimeException('Unable to remove the temporary XLSX file.');
            }
        }
    }

    /**
     * @return array{string, string, string, string, int|null, string, float|null}
     */
    public static function mapRow(Transaksi $transaksi): array
    {
        return [
            self::preventFormulaInjection($transaksi->kendaraan?->plat_nomor ?? ''),
            self::preventFormulaInjection($transaksi->areaParkir?->nama_area ?? ''),
            $transaksi->waktu_masuk?->format('Y-m-d H:i:s') ?? '',
            $transaksi->waktu_keluar?->format('Y-m-d H:i:s') ?? '',
            $transaksi->durasi_jam,
            self::preventFormulaInjection($transaksi->status),
            $transaksi->biaya_total === null ? null : (float) $transaksi->biaya_total,
        ];
    }

    private static function preventFormulaInjection(string $value): string
    {
        if (in_array($value[0] ?? '', ['=', '+', '-', '@', "\t", "\r"], true) && ! is_numeric($value)) {
            return "'".$value;
        }

        return $value;
    }
}
