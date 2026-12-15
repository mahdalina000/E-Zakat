<?php

namespace App\Services;

use App\Models\ZakatRecord;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ZakatRecordExport implements FromCollection, WithHeadings, WithTitle, WithMapping, ShouldAutoSize, WithEvents
{
    protected $userIds;
    protected $jenis;
    protected array $kategori = [];
    protected int $rowNumber = 0;

    public function __construct(array $userIds = [], ?string $jenis = null, $kategori = null)
    {
        $this->userIds = $userIds;
        $this->jenis = $jenis;
        // Dukung string tunggal (backward-compat) maupun array multi-pilih.
        $this->kategori = is_array($kategori)
            ? array_values(array_filter($kategori))
            : ($kategori ? [$kategori] : []);
        $this->rowNumber = 0;
    }

    public function collection(): Collection
    {
        $query = ZakatRecord::with('user');
        if (!empty($this->userIds)) {
            $query->whereIn('user_id', $this->userIds);
        }
        if ($this->jenis) {
            $query->byType($this->jenis);
        }
        // "semuanya" / "semua" = tanpa filter (ambil semua catatan).
        $kategoriAktif = array_values(array_diff($this->kategori, ['semuanya', 'semua']));

        if (! empty($kategoriAktif)) {
            $query->where(function ($q) use ($kategoriAktif) {
                foreach ($kategoriAktif as $k) {
                    if ($k === 'gharimin') {
                        $q->orWhereHas('user.wargaProfile', fn ($inner) => $inner->where('zakat_category', 'penerima_gharimin'));
                    } elseif ($k === 'kurang_mampu') {
                        $q->orWhereHas('user.wargaProfile', fn ($inner) => $inner->whereIn('zakat_category', ['penerima_fakir', 'penerima_miskin']));
                    } elseif ($k === 'penerima') {
                        // Semua golongan penerima (fakir, miskin, gharimin, dst).
                        $q->orWhereHas('user.wargaProfile', fn ($inner) => $inner->where('zakat_category', 'like', 'penerima%'));
                    } elseif ($k === 'pemberi') {
                        $q->orWhereHas('user.wargaProfile', fn ($inner) => $inner->where('zakat_category', 'pemberi'));
                    } elseif ($k === 'fakir') {
                        $q->orWhereHas('user.wargaProfile', fn ($inner) => $inner->where('zakat_category', 'penerima_fakir'));
                    } elseif ($k === 'miskin') {
                        $q->orWhereHas('user.wargaProfile', fn ($inner) => $inner->where('zakat_category', 'penerima_miskin'));
                    } elseif ($k === 'mustahik_lain') {
                        $lain = [
                            'penerima_amil', 'penerima_mualaf', 'penerima_riqab',
                            'penerima_fisabilillah', 'penerima_ibnu_sabil', 'penerima_lainnya',
                        ];
                        $q->orWhereHas('user.wargaProfile', fn ($inner) => $inner->whereIn('zakat_category', $lain));
                    }
                }
            });
        }
        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Warga',
            'Email',
            'Jenis Zakat',
            'Jiwa',
            'Beras (kg)',
            'Emas (gram)',
            'Total Nilai (Rp)',
            'Tanggal Bayar',
            'Metode',
            'No. Referensi',
            'Keterangan',
            'Dicatat Pada',
        ];
    }

    public function title(): string
    {
        $prefix = 'pencatatan-zakat';
        if ($this->kategori) {
            $prefix .= '-' . implode('-', $this->kategori);
        }
        if ($this->jenis) {
            $prefix .= '-' . $this->jenis;
        }
        return $prefix . '-' . now()->format('Y-m-d-His');
    }

    public function map($record): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $record->user->name ?? 'Tidak diketahui',
            $record->user->email ?? '-',
            $record->zakatTypeLabel(),
            $record->jiwa_count,
            $record->beras_kg,
            $record->gold_gram,
            (float) $record->total_amount,
            $record->payment_date?->format('d M Y'),
            $record->paymentMethodLabel(),
            $record->reference_number,
            $record->notes,
            $record->created_at?->format('d M Y H:i'),
        ];
    }

    /**
     * Styling otomatis: header hijau tua, border semua sel, format Rupiah.
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // ===== HEADER (baris 1): hijau tua E-Zakat #1B4332 + teks putih bold =====
                $sheet->getStyle('A1:' . $highestColumn . '1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                        'size' => 11,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '1B4332'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(24);

                // ===== BORDER: seluruh area tabel (header + data) =====
                if ($highestRow >= 1) {
                    $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'A9C0AA'],
                            ],
                        ],
                    ]);
                }

                // ===== FORMAT RUPIAH: kolom "Total Nilai (Rp)" = kolom H (8) =====
                if ($highestRow >= 2) {
                    $sheet->getStyle('H2:H' . $highestRow)
                        ->getNumberFormat()
                        ->setFormatCode('"Rp "#,##0');
                    $sheet->getStyle('H2:H' . $highestRow)
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // ===== ALIGNMENT DATA: kolom No & numerik di tengah =====
                if ($highestRow >= 2) {
                    $sheet->getStyle('A2:A' . $highestRow)
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('E2:G' . $highestRow)
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            },
        ];
    }
}
