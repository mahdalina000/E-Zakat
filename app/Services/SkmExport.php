<?php

namespace App\Services;

use App\Http\Controllers\SkmController;
use App\Models\SkmResponse;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SkmExport implements WithMultipleSheets, Export
{
    protected $responses;
    protected $averages;
    protected $questions;
    protected int $count = 0;
    protected float $overall = 0.0;

    public function __construct($responses = null)
    {
        $this->responses = $responses ?? SkmResponse::with('user')->orderByDesc('created_at')->get();
        $this->questions = SkmController::QUESTIONS;

        $this->averages = [];
        $count = $this->responses->count();
        $this->count = $count;
        if ($count > 0) {
            foreach ($this->questions as $i => $q) {
                $sum = 0; $n = 0;
                foreach ($this->responses as $rsp) {
                    if (isset($rsp->answers[$i])) { $sum += (int) $rsp->answers[$i]; $n++; }
                }
                $this->averages[$i] = $n ? round($sum / $n, 2) : 0;
            }
            $this->overall = round(array_sum($this->averages) / max(1, count($this->averages)), 2);
        }
    }

    public function sheets(): array
    {
        return [
            new SkmSummarySheet($this->questions, $this->averages, $this->count, $this->overall),
            new SkmDetailSheet($this->responses, $this->questions),
        ];
    }
}

class SkmSummarySheet implements FromCollection, WithHeadings, WithMapping, WithTitle, WithEvents
{
    protected $questions;
    protected $averages;
    protected int $count;
    protected float $overall;

    public function __construct($questions, $averages, int $count = 0, float $overall = 0.0)
    {
        $this->questions = $questions;
        $this->averages = $averages;
        $this->count = $count;
        $this->overall = $overall;
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function headings(): array
    {
        return ['No', 'Pertanyaan', 'Rata-rata Skor (1-5)'];
    }

    public function collection(): Enumerable
    {
        return collect($this->questions)->map(function ($q, $i) {
            return [
                'no' => $i + 1,
                'q' => $q,
                'avg' => $this->averages[$i] ?? 0,
            ];
        });
    }

    public function map($row): array
    {
        return [$row['no'], $row['q'], $row['avg']];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Judul di baris 1
                $sheet->insertNewRowBefore(1, 3);
                $sheet->mergeCells('A1:C1');
                $sheet->setCellValue('A1', 'REKAP SURVEI KEPUASAN MASYARAKAT (SKM) — E-ZAKAT BANJARBARU');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '1B4332']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(26);

                $sheet->mergeCells('A2:C2');
                $sheet->setCellValue('A2', 'Jumlah responden: ' . $this->count . ' · Nilai rata-rata keseluruhan: ' . number_format($this->overall, 2, ',', '.') . ' dari 5');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => ['size' => 10, 'color' => ['rgb' => '52645A']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Header tabel (baris 4 setelah 3 baris disisipkan)
                $hdr = 4;
                $sheet->getStyle("A{$hdr}:C{$hdr}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1B4332']],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension($hdr)->setRowHeight(22);

                $endRow = $hdr + count($this->questions);
                $sheet->getStyle("A{$hdr}:C{$endRow}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'C8D3CB']]],
                ]);

                // Tebalkan garis pemisah header→data
                $sheet->getStyle("A{$hdr}:C{$hdr}")->getBorders()->getBottom()
                    ->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('1B4332');

                // Striped baris + rata tengah kolom No & skor
                for ($r = $hdr + 1; $r <= $endRow; $r++) {
                    if (($r - $hdr) % 2 === 0) {
                        $sheet->getStyle("A{$r}:C{$r}")->getFill()
                            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F2F7F3');
                    }
                    $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("C{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("A{$r}:C{$r}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                    $sheet->getStyle("B{$r}")->getAlignment()->setWrapText(true);
                }

                // Format angka 2 desimal kolom C
                $sheet->getStyle("C" . ($hdr + 1) . ":C{$endRow}")
                    ->getNumberFormat()->setFormatCode('0.00');

                $sheet->getColumnDimension('A')->setWidth(6);
                $sheet->getColumnDimension('B')->setWidth(78);
                $sheet->getColumnDimension('C')->setWidth(20);

                // Bekukan judul + header agar tetap terlihat saat digulir
                $sheet->freezePane('A' . ($hdr + 1));
            },
        ];
    }
}

class SkmDetailSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, WithEvents
{
    protected $responses;
    protected $questions;

    public function __construct($responses, $questions)
    {
        $this->responses = $responses;
        $this->questions = $questions;
    }

    public function title(): string
    {
        return 'Detail Responden';
    }

    public function headings(): array
    {
        $head = ['No', 'Tanggal', 'Nama Responden'];
        foreach ($this->questions as $i => $q) {
            $head[] = 'Q' . ($i + 1);
        }
        $head[] = 'Komentar / Saran';
        return $head;
    }

    public function collection(): Enumerable
    {
        return $this->responses->values();
    }

    public function map($rsp): array
    {
        $row = [
            $rsp->id,
            $rsp->created_at?->format('d-m-Y H:i') ?? '-',
            $rsp->user?->name ?? 'Anonim',
        ];
        foreach ($this->questions as $i => $q) {
            $row[] = $rsp->answers[$i] ?? '-';
        }
        $row[] = $rsp->comment ?? '';
        return $row;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $total = count($this->questions) + 4;
                $lastCol = $this->col($total);
                $last = $this->responses->count() + 1;

                $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1B4332']],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(34);

                if ($last > 1) {
                    $sheet->getStyle("A1:{$lastCol}{$last}")->applyFromArray([
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'C8D3CB']]],
                    ]);

                    // Zebra striping agar baris mudah dibaca
                    for ($r = 2; $r <= $last; $r++) {
                        if ($r % 2 === 0) {
                            $sheet->getStyle("A{$r}:{$lastCol}{$r}")->getFill()
                                ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F2F7F3');
                        }
                    }

                    // Rata tengah untuk nomor & skor Q1..Q10
                    $sheet->getStyle("A2:A{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $qStart = 4; // kolom D
                    $qEnd = $qStart + count($this->questions) - 1;
                    $sheet->getStyle($this->col($qStart) . "2:" . $this->col($qEnd) . "{$last}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("B2:B{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $sheet->getColumnDimension('A')->setWidth(6);
                $sheet->getColumnDimension('B')->setWidth(18);
                $sheet->getColumnDimension('C')->setWidth(26);
                for ($i = 0; $i < count($this->questions); $i++) {
                    $sheet->getColumnDimension($this->col(4 + $i))->setWidth(7);
                }
                $sheet->getColumnDimension($this->col(4 + count($this->questions)))->setWidth(42);

                // Baris RATA-RATA di bawah data
                if ($last > 1) {
                    $avgRow = $last + 1;
                    $sheet->mergeCells("A{$avgRow}:C{$avgRow}");
                    $sheet->setCellValue("A{$avgRow}", 'RATA-RATA');
                    $qStart = 4;
                    $qEnd = $qStart + count($this->questions) - 1;
                    for ($c = $qStart; $c <= $qEnd; $c++) {
                        $col = $this->col($c);
                        $sheet->setCellValue("{$col}{$avgRow}", "=IFERROR(ROUND(AVERAGE({$col}2:{$col}{$last}),2),0)");
                    }
                    $sheet->getStyle("A{$avgRow}:{$lastCol}{$avgRow}")->applyFromArray([
                        'font' => ['bold' => true, 'color' => ['rgb' => '1B4332']],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E3EFE6']],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'C8D3CB']]],
                    ]);
                    $sheet->getStyle("A{$avgRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($this->col($qStart) . "{$avgRow}:" . $this->col($qEnd) . "{$avgRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle($this->col($qStart) . "{$avgRow}:" . $this->col($qEnd) . "{$avgRow}")
                        ->getNumberFormat()->setFormatCode('0.00');
                }

                // Bekukan kolom identitas + header agar tetap terlihat saat digulir
                $sheet->freezePane('D2');
            },
        ];
    }

    private function col(int $n): string
    {
        $c = '';
        while ($n > 0) {
            $c = chr(65 + (($n - 1) % 26)) . $c;
            $n = intdiv($n - 1, 26);
        }
        return $c;
    }
}
