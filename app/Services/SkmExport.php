<?php

namespace App\Services;

use App\Http\Controllers\SkmController;
use App\Models\SkmResponse;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SkmExport implements WithMultipleSheets
{
    protected $responses;
    protected $averages;
    protected $questions;

    public function __construct($responses = null)
    {
        $this->responses = $responses ?? SkmResponse::with('user')->orderByDesc('created_at')->get();
        $this->questions = SkmController::QUESTIONS;

        $this->averages = [];
        $count = $this->responses->count();
        if ($count > 0) {
            foreach ($this->questions as $i => $q) {
                $sum = 0; $n = 0;
                foreach ($this->responses as $rsp) {
                    if (isset($rsp->answers[$i])) { $sum += (int) $rsp->answers[$i]; $n++; }
                }
                $this->averages[$i] = $n ? round($sum / $n, 2) : 0;
            }
        }
    }

    public function sheets(): array
    {
        return [
            new SkmSummarySheet($this->questions, $this->averages),
            new SkmDetailSheet($this->responses, $this->questions),
        ];
    }
}

class SkmSummarySheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithEvents
{
    protected $questions;
    protected $averages;

    public function __construct($questions, $averages)
    {
        $this->questions = $questions;
        $this->averages = $averages;
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function headings(): array
    {
        return ['No', 'Pertanyaan', 'Rata-rata Skor (1-5)'];
    }

    public function collection()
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
                $last = count($this->questions) + 1;
                $sheet->getStyle('A1:C1')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '246C42']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle("A1:C{$last}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D0D5DD']]],
                ]);
                $sheet->getColumnDimension('B')->setWidth(70);
                $sheet->getColumnDimension('C')->setWidth(22);
            },
        ];
    }
}

class SkmDetailSheet implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithEvents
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

    public function collection()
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
                $last = $this->responses->count() + 1;
                $total = count($this->questions) + 4; // No, Tanggal, Nama + Q1..Q10 + Komentar
                $sheet->getStyle("A1:{$this->col($total)}1")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '246C42']],
                ]);
                if ($last > 1) {
                    $sheet->getStyle("A1:{$this->col($total)}{$last}")->applyFromArray([
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D0D5DD']]],
                    ]);
                }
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
