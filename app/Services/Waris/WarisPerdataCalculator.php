<?php

namespace App\Services\Waris;

/**
 * Kalkulator Waris berdasarkan Hukum Perdata (KUHPerdata / Burgerlijk Wetboek).
 *
 * Kaidah yang dipakai:
 * 1. Harta bersih = harta − hutang − biaya pemakaman − wasiat (maks. 1/3).
 * 2. Penggolongan ahli waris (Pasal 852–873):
 *    - Golongan I  : pasangan yang hidup terlama + anak-anak (dan keturunannya).
 *    - Golongan II : orang tua + saudara-saudara pewaris (dan keturunannya).
 *    - Golongan III: keluarga sedarah garis lurus ke atas (kakek/nenek).
 *    Golongan yang lebih dekat menutup golongan yang lebih jauh.
 * 3. Golongan I (Pasal 852 & 852a):
 *    - Anak mewaris tanpa membedakan laki-laki/perempuan dan urutan kelahiran (kepala demi kepala).
 *    - Suami/istri yang hidup terlama disamakan dengan seorang anak sah;
 *      bila tidak ada anak, ia mewaris seluruh harta.
 * 4. Golongan II (Pasal 854–857):
 *    - Ayah & ibu + 1 saudara  : ayah 1/3, ibu 1/3, saudara 1/3.
 *    - Ayah & ibu + ≥2 saudara : ayah 1/4, ibu 1/4, saudara 1/2.
 *    - Satu orang tua hidup    : 1 saudara → 1/2; 2 saudara → 1/3; >2 saudara → 1/4.
 *    - Kedua orang tua meninggal: seluruhnya untuk saudara, dibagi rata.
 *    - Saudara tiri (seibu) mengikuti Pasal 857: bagian saudara dibelah dua
 *      (garis ayah dan garis ibu).
 * 5. Golongan III (Pasal 853): harta dibelah dua untuk garis ayah dan garis ibu;
 *    dalam satu garis, yang terdekat derajatnya mengambil bagian garis itu.
 * 6. Bila tidak ada ahli waris sama sekali: harta diserahkan ke negara.
 */
class WarisPerdataCalculator
{
    public const HUKUM = 'perdata';

    public function hitung(
        float $totalHarta,
        string $pewarisJk,
        bool $adaIstri = false,
        bool $adaSuami = false,
        int $jumlahIstri = 1,
        int $jumlahAnakL = 0,
        int $jumlahAnakP = 0,
        bool $adaAyah = false,
        bool $adaIbu = false,
        int $jumlahSaudaraL = 0,
        int $jumlahSaudaraP = 0,
        int $jumlahSaudaraSeibu = 0,
        int $jumlahCucuL = 0,
        int $jumlahCucuP = 0,
        bool $adaKakek = false,
        bool $adaNenekIbu = false,
        bool $adaNenekAyah = false,
        float $hutang = 0,
        float $wasiat = 0,
        float $biayaPemakaman = 0
    ): array {
        $keterangan = [];

        // ===== 1. Harta bersih =====
        $hutang = max(0, $hutang);
        $biayaPemakaman = max(0, $biayaPemakaman);
        $wasiatDiminta = max(0, $wasiat);
        $batasWasiat = $totalHarta / 3;
        $wasiat = min($wasiatDiminta, $batasWasiat);

        $hartaBersih = max(0, $totalHarta - $hutang - $biayaPemakaman - $wasiat);

        if ($hutang > 0 || $biayaPemakaman > 0 || $wasiat > 0) {
            $keterangan[] = 'Harta bersih Rp ' . $this->rupiah($hartaBersih)
                . ' = harta Rp ' . $this->rupiah($totalHarta)
                . ' − hutang Rp ' . $this->rupiah($hutang)
                . ' − biaya pemakaman Rp ' . $this->rupiah($biayaPemakaman)
                . ' − wasiat Rp ' . $this->rupiah($wasiat);
            if ($wasiatDiminta > $batasWasiat) {
                $keterangan[] = 'Wasiat dibatasi maksimal 1/3 harta (Rp ' . $this->rupiah($batasWasiat) . ').';
            }
        }

        // ===== Normalisasi input =====
        $anakL = max(0, $jumlahAnakL);
        $anakP = max(0, $jumlahAnakP);
        $cucuL = max(0, $jumlahCucuL);
        $cucuP = max(0, $jumlahCucuP);
        $sdrL = max(0, $jumlahSaudaraL);
        $sdrP = max(0, $jumlahSaudaraP);
        $sdrSeibu = max(0, $jumlahSaudaraSeibu);

        $adaAnak = ($anakL + $anakP) > 0;
        $adaCucu = ($cucuL + $cucuP) > 0;
        $adaPasangan = ($pewarisJk === 'L' && $adaIstri) || ($pewarisJk === 'P' && $adaSuami);
        $jumlahPasangan = ($pewarisJk === 'L') ? max(1, $jumlahIstri) : 1;
        $labelPasangan = ($pewarisJk === 'L')
            ? ($jumlahPasangan > 1 ? 'Istri (' . $jumlahPasangan . ')' : 'Istri')
            : 'Suami';

        // ===== 2. Golongan I: pasangan + anak/keturunan =====
        if ($adaPasangan || $adaAnak || $adaCucu) {
            $claimer = [];

            // Hitung "kepala" (stirpes). Cucu menggantikan anak bila tidak ada anak.
            $perAnak = [];
            $anakTotal = $anakL + $anakP;
            $cucuTotal = $cucuL + $cucuP;

            $stirpes = 0;
            if ($adaAnak) {
                $stirpes = $anakTotal;
            } elseif ($adaCucu) {
                // cucu = 1 pancang pengganti anak
                $stirpes = 1;
            }
            if ($adaPasangan) {
                $stirpes += 1;
            }
            $stirpes = max(1, $stirpes);
            $porsiSatu = 1 / $stirpes;

            if ($adaPasangan) {
                $claimer[] = ['label' => $labelPasangan, 'porsi' => $porsiSatu];
                $keterangan[] = 'Pasal 852a KUHPerdata: ' . ($pewarisJk === 'L' ? 'istri' : 'suami')
                    . ' yang hidup terlama disamakan dengan seorang anak sah ('
                    . $this->pecahan($porsiSatu) . ' bagian).';
            }

            if ($adaAnak) {
                if ($anakL > 0) {
                    $claimer[] = ['label' => 'Anak laki-laki (' . $anakL . ')', 'porsi' => $porsiSatu * $anakL];
                }
                if ($anakP > 0) {
                    $claimer[] = ['label' => 'Anak perempuan (' . $anakP . ')', 'porsi' => $porsiSatu * $anakP];
                }
                $keterangan[] = 'Pasal 852 KUHPerdata: anak mewaris kepala demi kepala '
                    . 'tanpa membedakan laki-laki atau perempuan (masing-masing ' . $this->pecahan($porsiSatu) . ').';
            } elseif ($adaCucu) {
                $porsiCucu = $porsiSatu;
                if ($cucuL > 0) {
                    $claimer[] = ['label' => 'Cucu laki-laki (' . $cucuL . ')', 'porsi' => $porsiCucu * ($cucuL / $cucuTotal)];
                }
                if ($cucuP > 0) {
                    $claimer[] = ['label' => 'Cucu perempuan (' . $cucuP . ')', 'porsi' => $porsiCucu * ($cucuP / $cucuTotal)];
                }
                $keterangan[] = 'Pasal 841–842 KUHPerdata: cucu mewaris sebagai pengganti anak (plaatsvervulling) '
                    . 'dan membagi bagian itu sama rata (' . $this->pecahan($porsiCucu) . ' untuk semua cucu).';
            }

            return $this->finalize($totalHarta, $hartaBersih, $hasil = $claimer, $keterangan, [
                'hutang' => $hutang,
                'biaya_pemakaman' => $biayaPemakaman,
                'wasiat' => $wasiat,
            ]);
        }

        // ===== 3. Golongan II: orang tua + saudara =====
        if ($adaAyah || $adaIbu || $sdrL > 0 || $sdrP > 0 || $sdrSeibu > 0) {
            $claimer = [];
            $jmlSaudara = $sdrL + $sdrP + $sdrSeibu;
            $duaOrangTua = $adaAyah && $adaIbu;
            $satuOrangTua = ($adaAyah xor $adaIbu);

            // Bagian orang tua
            $porsiAyah = 0.0;
            $porsiIbu = 0.0;
            if ($duaOrangTua) {
                if ($jmlSaudara === 0) {
                    // tidak ada saudara → seluruhnya untuk orang tua (dibagi dua sama besar)
                    $porsiAyah = 0.5;
                    $porsiIbu = 0.5;
                } elseif ($jmlSaudara === 1) {
                    $porsiAyah = 1 / 3;
                    $porsiIbu = 1 / 3;
                } else {
                    $porsiAyah = 1 / 4;
                    $porsiIbu = 1 / 4;
                }
            } elseif ($satuOrangTua) {
                if ($jmlSaudara === 0) {
                    $porsiAyah = $adaAyah ? 1.0 : 0.0;
                    $porsiIbu = $adaIbu ? 1.0 : 0.0;
                } elseif ($jmlSaudara === 1) {
                    if ($adaAyah) { $porsiAyah = 1 / 2; } else { $porsiIbu = 1 / 2; }
                } elseif ($jmlSaudara === 2) {
                    if ($adaAyah) { $porsiAyah = 1 / 3; } else { $porsiIbu = 1 / 3; }
                } else {
                    if ($adaAyah) { $porsiAyah = 1 / 4; } else { $porsiIbu = 1 / 4; }
                }
            }

            if ($porsiAyah > 0) {
                $claimer[] = ['label' => 'Ayah', 'porsi' => $porsiAyah];
            }
            if ($porsiIbu > 0) {
                $claimer[] = ['label' => 'Ibu', 'porsi' => $porsiIbu];
            }
            if ($duaOrangTua && $jmlSaudara > 0) {
                $keterangan[] = 'Pasal 854 KUHPerdata: ayah dan ibu masing-masing '
                    . ($jmlSaudara === 1 ? '1/3' : '1/4') . ' bagian, sisanya untuk saudara.';
            } elseif ($satuOrangTua && $jmlSaudara > 0) {
                $keterangan[] = 'Pasal 855 KUHPerdata: orang tua yang hidup terlama mendapat '
                    . $this->pecahan($porsiAyah ?: $porsiIbu) . ' bagian, sisanya untuk saudara.';
            } elseif ($satuOrangTua) {
                $keterangan[] = 'Pasal 855 KUHPerdata: orang tua yang hidup terlama mewaris seluruh harta.';
            } elseif ($duaOrangTua) {
                $keterangan[] = 'Pasal 855 KUHPerdata: ayah dan ibu mewaris seluruh harta, dibagi dua sama besar.';
            }

            $sisaSaudara = max(0.0, 1.0 - $porsiAyah - $porsiIbu);

            if ($sisaSaudara > 0 && $jmlSaudara > 0) {
                $kandung = $sdrL + $sdrP;

                if ($kandung === 0) {
                    // hanya saudara seibu
                    $bagian = $sisaSaudara / $sdrSeibu;
                    $claimer[] = ['label' => 'Saudara seibu (' . $sdrSeibu . ')', 'porsi' => $sisaSaudara];
                    $keterangan[] = $sdrSeibu . ' saudara seibu mewaris ' . $this->pecahan($sisaSaudara)
                        . ' bagian, dibagi rata (' . $this->pecahan($bagian) . ' per orang).';
                } elseif ($sdrSeibu === 0) {
                    // saudara kandung saja — dibagi rata tanpa membedakan laki-laki/perempuan
                    $bagian = $sisaSaudara / $kandung;
                    if ($sdrL > 0) {
                        $claimer[] = ['label' => 'Saudara laki-laki (' . $sdrL . ')', 'porsi' => $bagian * $sdrL];
                    }
                    if ($sdrP > 0) {
                        $claimer[] = ['label' => 'Saudara perempuan (' . $sdrP . ')', 'porsi' => $bagian * $sdrP];
                    }
                    $keterangan[] = 'Pasal 856–857 KUHPerdata: saudara kandung mewaris ' . $this->pecahan($sisaSaudara)
                        . ' bagian, dibagi rata tanpa membedakan laki-laki atau perempuan ('
                        . $this->pecahan($bagian) . ' per orang).';
                } else {
                    // saudara kandung + saudara seibu → Pasal 857: harta dibelah dua garis
                    $garisAyah = $sisaSaudara / 2;   // saudara kandung saja
                    $garisIbu = $sisaSaudara / 2;    // saudara kandung + saudara seibu

                    $bagianKandungAyah = $kandung > 0 ? $garisAyah / $kandung : 0;
                    $bagianGarisIbu = $garisIbu / ($kandung + $sdrSeibu);

                    $porsiKandung = $bagianKandungAyah + $bagianGarisIbu; // per saudara kandung
                    $porsiSeibu = $bagianGarisIbu;                        // per saudara seibu

                    if ($sdrL > 0) {
                        $claimer[] = ['label' => 'Saudara laki-laki (' . $sdrL . ')', 'porsi' => $porsiKandung * $sdrL];
                    }
                    if ($sdrP > 0) {
                        $claimer[] = ['label' => 'Saudara perempuan (' . $sdrP . ')', 'porsi' => $porsiKandung * $sdrP];
                    }
                    $claimer[] = ['label' => 'Saudara seibu (' . $sdrSeibu . ')', 'porsi' => $porsiSeibu * $sdrSeibu];
                    $keterangan[] = 'Pasal 857 KUHPerdata: bagian saudara dibelah dua (garis ayah dan garis ibu). '
                        . 'Saudara seibu hanya mewaris dari garis ibu.';
                }
            }

            return $this->finalize($totalHarta, $hartaBersih, $claimer, $keterangan, [
                'hutang' => $hutang,
                'biaya_pemakaman' => $biayaPemakaman,
                'wasiat' => $wasiat,
            ]);
        }

        // ===== 4. Golongan III: kakek & nenek (garis lurus ke atas) =====
        $kakek = $adaKakek;
        $nenekAyah = $adaNenekAyah;
        $nenekIbu = $adaNenekIbu;

        if ($kakek || $nenekAyah || $nenekIbu) {
            $claimer = [];
            $garisAyah = $kakek || $nenekAyah;
            $garisIbu = $nenekIbu;

            $porsiGarisAyah = $garisAyah && $garisIbu ? 0.5 : ($garisAyah ? 1.0 : 0.0);
            $porsiGarisIbu = $garisIbu && $garisAyah ? 0.5 : ($garisIbu ? 1.0 : 0.0);

            if ($garisAyah) {
                $jmlAyah = ($kakek ? 1 : 0) + ($nenekAyah ? 1 : 0);
                if ($kakek) {
                    $claimer[] = ['label' => 'Kakek', 'porsi' => $porsiGarisAyah / $jmlAyah];
                }
                if ($nenekAyah) {
                    $claimer[] = ['label' => 'Nenek (dari ayah)', 'porsi' => $porsiGarisAyah / $jmlAyah];
                }
            }
            if ($garisIbu) {
                $claimer[] = ['label' => 'Nenek (dari ibu)', 'porsi' => $porsiGarisIbu];
            }

            $keterangan[] = 'Pasal 853 KUHPerdata: harta dibelah dua untuk garis ayah dan garis ibu; '
                . 'dalam satu garis, keluarga yang terdekat derajatnya mengambil bagian garis itu.';

            return $this->finalize($totalHarta, $hartaBersih, $claimer, $keterangan, [
                'hutang' => $hutang,
                'biaya_pemakaman' => $biayaPemakaman,
                'wasiat' => $wasiat,
            ]);
        }

        // ===== 5. Tidak ada ahli waris =====
        $claimer = [['label' => 'Negara', 'porsi' => 1.0]];
        $keterangan[] = 'Pasal 873 KUHPerdata: tidak ada ahli waris — harta diserahkan kepada negara.';

        return $this->finalize($totalHarta, $hartaBersih, $claimer, $keterangan, [
            'hutang' => $hutang,
            'biaya_pemakaman' => $biayaPemakaman,
            'wasiat' => $wasiat,
        ]);
    }

    /**
     * Rapikan porsi agar total 1.0, lalu konversi ke rupiah.
     */
    private function finalize(float $totalHarta, float $hartaBersih, array $claimer, array $keterangan, array $potongan): array
    {
        $totalPorsi = array_sum(array_column($claimer, 'porsi'));

        if ($totalPorsi <= 0) {
            $claimer = [['label' => 'Negara', 'porsi' => 1.0]];
            $totalPorsi = 1.0;
        }

        if (abs($totalPorsi - 1.0) > 0.00001) {
            foreach ($claimer as &$c) {
                $c['porsi'] = $c['porsi'] / $totalPorsi;
            }
            unset($c);
        }

        $hasil = [];
        foreach ($claimer as $c) {
            $jumlah = 1;
            if (preg_match('/\((\d+)\)/', $c['label'], $m)) {
                $jumlah = max(1, (int) $m[1]);
            }
            $nilai = $c['porsi'] * $hartaBersih;
            $hasil[] = [
                'ahli' => $c['label'],
                'jumlah' => $jumlah,
                'porsi' => round($c['porsi'], 6),
                'persen' => round($c['porsi'] * 100, 2),
                'nilai' => round($nilai, 2),
                'nilai_perorang' => round($nilai / $jumlah, 2),
            ];
        }

        return [
            'hukum' => self::HUKUM,
            'totalHarta' => $totalHarta,
            'hartaBersih' => round($hartaBersih, 2),
            'potongan' => [
                'hutang' => $potongan['hutang'],
                'biaya_pemakaman' => $potongan['biaya_pemakaman'],
                'wasiat' => $potongan['wasiat'],
                'total' => round($potongan['hutang'] + $potongan['biaya_pemakaman'] + $potongan['wasiat'], 2),
            ],
            'hasil' => $hasil,
            'keterangan' => $keterangan,
            'total' => round($hartaBersih, 2),
        ];
    }

    /** Tampilkan porsi sebagai pecahan sederhana bila memungkinkan. */
    private function pecahan(float $p): string
    {
        $map = [
            [1.0, 'penuh'],
            [0.5, '1/2'],
            [0.25, '1/4'],
            [0.125, '1/8'],
            [1 / 3, '1/3'],
            [2 / 3, '2/3'],
            [1 / 6, '1/6'],
        ];
        foreach ($map as [$val, $label]) {
            if (abs($p - $val) < 0.001) {
                return $label;
            }
        }
        return round($p * 100, 2) . '%';
    }

    private function rupiah(float $nilai): string
    {
        return number_format($nilai, 0, ',', '.');
    }
}
