<?php

namespace Tests\Unit;

use App\Services\Waris\WarisPerdataCalculator;
use PHPUnit\Framework\TestCase;

class WarisPerdataCalculatorTest extends TestCase
{
    private function persen(array $r, string $ahli): float
    {
        foreach ($r['hasil'] as $h) {
            if ($h['ahli'] === $ahli) {
                return $h['persen'];
            }
        }
        return 0.0;
    }

    private function assertTuntas(array $r, float $harta): void
    {
        $total = array_sum(array_column($r['hasil'], 'nilai'));
        $this->assertEqualsWithDelta($harta, $total, 1.0, 'Total nilai harus sama dengan harta bersih');
        $this->assertEqualsWithDelta(100.0, array_sum(array_column($r['hasil'], 'persen')), 0.5);
    }

    public function test_pasangan_dan_anak_dibagi_rata(): void
    {
        // Istri disamakan dengan seorang anak (Pasal 852a) → 3 kepala → 1/3 masing-masing
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', adaIstri: true, jumlahAnakL: 1, jumlahAnakP: 1);
        $this->assertEqualsWithDelta(33.33, $this->persen($r, 'Istri'), 0.02);
        $this->assertEqualsWithDelta(33.33, $this->persen($r, 'Anak laki-laki (1)'), 0.02);
        $this->assertEqualsWithDelta(33.33, $this->persen($r, 'Anak perempuan (1)'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_anak_laki_dan_perempuan_sama_rata(): void
    {
        // Pasal 852: tanpa beda kelamin → 2 laki + 1 perempuan = 1/3 tiap kepala
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', jumlahAnakL: 2, jumlahAnakP: 1);
        $this->assertEqualsWithDelta(66.67, $this->persen($r, 'Anak laki-laki (2)'), 0.02);
        $this->assertEqualsWithDelta(33.33, $this->persen($r, 'Anak perempuan (1)'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_pasangan_tanpa_anak_mewaris_seluruh_harta(): void
    {
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', adaIstri: true);
        $this->assertEqualsWithDelta(100.0, $this->persen($r, 'Istri'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_ayah_ibu_dan_satu_saudara_sepertiga(): void
    {
        // Pasal 854 ayat (1): ayah 1/3, ibu 1/3, saudara 1/3
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', adaAyah: true, adaIbu: true, jumlahSaudaraL: 1);
        $this->assertEqualsWithDelta(33.33, $this->persen($r, 'Ayah'), 0.02);
        $this->assertEqualsWithDelta(33.33, $this->persen($r, 'Ibu'), 0.02);
        $this->assertEqualsWithDelta(33.33, $this->persen($r, 'Saudara laki-laki (1)'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_ayah_ibu_dan_lebih_dari_satu_saudara_seperempat(): void
    {
        // Pasal 854 ayat (2): ayah 1/4, ibu 1/4, saudara 1/2 (dibagi rata)
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', adaAyah: true, adaIbu: true, jumlahSaudaraL: 1, jumlahSaudaraP: 1);
        $this->assertEqualsWithDelta(25.0, $this->persen($r, 'Ayah'), 0.02);
        $this->assertEqualsWithDelta(25.0, $this->persen($r, 'Ibu'), 0.02);
        $this->assertEqualsWithDelta(25.0, $this->persen($r, 'Saudara laki-laki (1)'), 0.02);
        $this->assertEqualsWithDelta(25.0, $this->persen($r, 'Saudara perempuan (1)'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_saudara_saja_dibagi_rata(): void
    {
        // Pasal 856-857: saudara kandung dibagi rata tanpa beda kelamin
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', jumlahSaudaraL: 1, jumlahSaudaraP: 1);
        $this->assertEqualsWithDelta(50.0, $this->persen($r, 'Saudara laki-laki (1)'), 0.02);
        $this->assertEqualsWithDelta(50.0, $this->persen($r, 'Saudara perempuan (1)'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_cucu_sebagai_pengganti_anak(): void
    {
        // Pasal 841-842: cucu menggantikan anak, sama rata
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', jumlahCucuL: 1, jumlahCucuP: 1);
        $this->assertEqualsWithDelta(50.0, $this->persen($r, 'Cucu laki-laki (1)'), 0.02);
        $this->assertEqualsWithDelta(50.0, $this->persen($r, 'Cucu perempuan (1)'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_kakek_dan_nenek_garis_dibelah_dua(): void
    {
        // Pasal 853: garis ayah 1/2, garis ibu 1/2
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L', adaKakek: true, adaNenekIbu: true);
        $this->assertEqualsWithDelta(50.0, $this->persen($r, 'Kakek'), 0.02);
        $this->assertEqualsWithDelta(50.0, $this->persen($r, 'Nenek (dari ibu)'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_tanpa_ahli_waris_ke_negara(): void
    {
        // Pasal 873
        $r = (new WarisPerdataCalculator())->hitung(120000000, 'L');
        $this->assertEqualsWithDelta(100.0, $this->persen($r, 'Negara'), 0.02);
        $this->assertTuntas($r, 120000000);
    }

    public function test_golongan_satu_menutup_golongan_dua(): void
    {
        // Anak ada → ayah/ibu/saudara tidak mewaris
        $r = (new WarisPerdataCalculator())->hitung(
            120000000, 'L',
            jumlahAnakL: 1, adaAyah: true, adaIbu: true, jumlahSaudaraL: 2
        );
        $this->assertEqualsWithDelta(100.0, $this->persen($r, 'Anak laki-laki (1)'), 0.02);
        $this->assertEqualsWithDelta(0.0, $this->persen($r, 'Ayah'), 0.01);
        $this->assertEqualsWithDelta(0.0, $this->persen($r, 'Saudara laki-laki (2)'), 0.01);
        $this->assertTuntas($r, 120000000);
    }

    public function test_harta_bersih_memotong_kewajiban(): void
    {
        $r = (new WarisPerdataCalculator())->hitung(
            120000000, 'L',
            jumlahAnakL: 1,
            hutang: 10000000,
            wasiat: 50000000,   // dibatasi 1/3 × 120jt = 40jt
            biayaPemakaman: 5000000
        );
        $this->assertEqualsWithDelta(40000000, $r['potongan']['wasiat'], 1.0);
        $this->assertEqualsWithDelta(65000000, $r['hartaBersih'], 1.0);
        $this->assertTuntas($r, 65000000);
    }
}
