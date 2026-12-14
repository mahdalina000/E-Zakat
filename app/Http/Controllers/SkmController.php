<?php

namespace App\Http\Controllers;

use App\Models\SkmResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SkmController extends Controller
{
    public const QUESTIONS = [
        '1. Bagaimana Anda menilai kemudahan proses pendaftaran/pengajuan layanan?',
        '2. Bagaimana kecepatan pelayanan yang Anda terima?',
        '3. Bagaimana keramahan dan kesopanan petugas dalam melayani?',
        '4. Bagaimana kejelasan informasi yang diberikan kepada Anda?',
        '5. Bagaimana kemudahan akses layanan digital (website) E-Zakat?',
        '6. Bagaimana kesesuaian hasil layanan dengan kebutuhan Anda?',
        '7. Bagaimana kualitas sarana dan fasilitas penunjang layanan?',
        '8. Bagaimana ketepatan waktu penyelesaian layanan?',
        '9. Bagaimana ketersediaan sarana pengaduan/keluhan?',
        '10. Bagaimana penilaian Anda secara keseluruhan terhadap layanan E-Zakat?',
    ];

    private const QUARTER_LABELS = [
        1 => 'Jan–Mar',
        2 => 'Apr–Jun',
        3 => 'Jul–Sep',
        4 => 'Okt–Des',
    ];

    public static function quarterLabel(int $quarter): string
    {
        return self::QUARTER_LABELS[$quarter] ?? '';
    }

    public static function currentQuarter(): int
    {
        return intdiv(now()->month - 1, 3) + 1;
    }

    public static function activeYear(): int
    {
        return (int) now()->year;
    }

    public static function nextOpen(): Carbon
    {
        $year = self::activeYear();
        $quarter = self::currentQuarter();

        $nextYear = $year;
        $nextQuarter = $quarter + 1;
        if ($nextQuarter > 4) {
            $nextQuarter = 1;
            $nextYear++;
        }

        return Carbon::create($nextYear, ($nextQuarter - 1) * 3 + 1, 1);
    }

    public function index()
    {
        $year = self::activeYear();
        $quarter = self::currentQuarter();

        $alreadySubmitted = auth()->check()
            ? SkmResponse::where('user_id', auth()->id())
                ->where('year', $year)
                ->where('quarter', $quarter)
                ->exists()
            : false;

        return view('skm.index', [
            'questions' => self::QUESTIONS,
            'year' => $year,
            'quarter' => $quarter,
            'quarterLabel' => self::quarterLabel($quarter),
            'alreadySubmitted' => $alreadySubmitted,
            'nextOpen' => self::nextOpen(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->check(), 403);

        $year = self::activeYear();
        $quarter = self::currentQuarter();

        // Validasi backend: satu user hanya boleh mengisi 1x per triwulan.
        $alreadySubmitted = SkmResponse::where('user_id', auth()->id())
            ->where('year', $year)
            ->where('quarter', $quarter)
            ->exists();

        if ($alreadySubmitted) {
            return back()
                ->withInput()
                ->with('info', __('Anda sudah mengisi survei pada periode triwulan ini.'))
                ->withErrors(['answers' => __('Anda hanya dapat mengisi survei 1 kali per triwulan.')]);
        }

        $data = $request->validate([
            'answers' => ['required', 'array', 'size:10'],
            'answers.*' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        SkmResponse::create([
            'user_id' => auth()->id(),
            'answers' => array_values($data['answers']),
            'comment' => $data['comment'] ?? null,
            'year' => $year,
            'quarter' => $quarter,
        ]);

        return redirect()->route('skm.index')->with('success', __('Terima kasih! Jawaban survei Anda telah tersimpan.'));
    }

    public function adminSummary(Request $request)
    {
        $years = SkmResponse::query()
            ->selectRaw('DISTINCT `year`')
            ->whereNotNull('year')
            ->orderByDesc('year')
            ->pluck('year');

        $filterYear = $request->filled('year') ? (int) $request->input('year') : null;
        $filterQuarter = $request->filled('quarter') ? (int) $request->input('quarter') : null;

        $responses = SkmResponse::with('user')
            ->forPeriod($filterYear, $filterQuarter)
            ->orderByDesc('created_at')
            ->get();

        $count = $responses->count();
        $averages = [];
        $dist = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

        if ($count > 0) {
            foreach (self::QUESTIONS as $i => $q) {
                $sum = 0; $n = 0;
                foreach ($responses as $rsp) {
                    if (isset($rsp->answers[$i])) { $sum += (int) $rsp->answers[$i]; $n++; }
                }
                $averages[$i] = $n ? round($sum / $n, 2) : 0;
            }
            foreach ($responses as $rsp) {
                foreach ($rsp->answers as $a) {
                    $a = (int) $a;
                    if (isset($dist[$a])) $dist[$a]++;
                }
            }
        }
        $overall = $count > 0 ? round(array_sum($averages) / max(1, count($averages)), 2) : 0;

        return view('admin.skm-summary', [
            'responses' => $responses,
            'count' => $count,
            'averages' => $averages,
            'questions' => self::QUESTIONS,
            'overall' => $overall,
            'dist' => $dist,
            'years' => $years,
            'filterYear' => $filterYear,
            'filterQuarter' => $filterQuarter,
        ]);
    }

    /**
     * Export hasil SKM ke Excel (2 sheet: ringkasan + detail responden).
     */
    public function export(Request $request)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $filterYear = $request->filled('year') ? (int) $request->input('year') : null;
        $filterQuarter = $request->filled('quarter') ? (int) $request->input('quarter') : null;

        $responses = SkmResponse::with('user')
            ->forPeriod($filterYear, $filterQuarter)
            ->orderByDesc('created_at')
            ->get();

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Services\SkmExport($responses),
            'rekap-skm-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
