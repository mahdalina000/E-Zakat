<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

/**
 * Layanan geocoding alamat → koordinat (lat/lng) menggunakan
 * Nominatim/OpenStreetMap (gratis, tanpa API key).
 *
 * PENTING: hasil di-cache 24 jam untuk menghindari rate-limit Nominatim.
 * Alamat di luar Kota Banjarbaru ditolak (aplikasi berfokus Banjarbaru).
 */
class GeocoderService
{
    private string $searchUrl = 'https://nominatim.openstreetmap.org/search';

    /**
     * Geocode alamat menjadi koordinat.
     *
     * Mengembalikan array ['lat', 'lng', 'display_name'] jika ditemukan,
     * atau null jika tidak ditemukan / gagal.
     */
    public function geocode(string $query): ?array
    {
        $query = trim($query);
        if ($query === '') {
            return null;
        }

        // Kandidat diprioritaskan dengan konteks Banjarbaru agar tidak
        // salah mengarahkan ke kota lain yang kebetulan punya nama jalan sama.
        $base = $this->cleanQuery($query);

        $candidates = [$query];
        if ($base !== '') {
            $candidates[] = $base . ', Banjarbaru, Kalimantan Selatan, Indonesia';
            if (!str_contains(strtolower($base), 'banjarbaru')) {
                $candidates[] = $base . ' Banjarbaru';
            }
            if ($base !== $query) {
                $candidates[] = $base;
            }
        }

        foreach ($candidates as $q) {
            $result = Cache::remember(
                'geocode:' . md5(strtolower($q)),
                86400,
                fn () => $this->request($q)
            );
            if ($result !== null) {
                return $result;
            }
        }

        return null;
    }

    /**
     * Coba beberapa query secara berurutan dan kembalikan hasil geocode
     * PERTAMA yang berada di dalam Kota Banjarbaru. Berguna ketika alamat
     * lengkap terlalu rinci untuk Nominatim, sehingga perlu fallback ke
     * versi yang lebih ringkas (kelurahan/kecamatan).
     */
    public function geocodeFirstInBanjarbaru(array $queries): ?array
    {
        $seen = [];
        foreach ($queries as $q) {
            $q = trim((string) $q);
            if ($q === '' || isset($seen[strtolower($q)])) {
                continue;
            }
            $seen[strtolower($q)] = true;

            $geo = $this->geocode($q);
            if ($geo !== null && $this->isInBanjarbaru($geo)) {
                return $geo;
            }
        }

        return null;
    }

    /**
     * Cek apakah hasil geocode mengarah ke dalam Kota Banjarbaru.
     */
    public function isInBanjarbaru(array $geo): bool
    {
        $display = strtolower($geo['display_name'] ?? '');

        // Terima jika display_name menyebut Banjarbaru.
        if (str_contains($display, 'banjarbaru')) {
            return true;
        }

        // Tolak dua kota tetangga yang sering tertukar.
        if (str_contains($display, 'kotabaru') || str_contains($display, 'banjarmasin')) {
            return false;
        }

        // Fallback: jika display_name tidak menyebut kota, periksa koordinat
        // berada di dalam area Kota Banjarbaru (perkiraan bounding box).
        $lat = $geo['lat'] ?? null;
        $lng = $geo['lng'] ?? null;
        if ($lat !== null && $lng !== null) {
            if ($lat >= -3.55 && $lat <= -3.38 && $lng >= 114.70 && $lng <= 114.96) {
                return true;
            }
        }

        return false;
    }

    /**
     * Bersihkan query: buang prefiks jalan/nama gelar, nomor bangunan,
     * dan "Km N" agar lebih mudah dicocokkan oleh Nominatim.
     */
    protected function cleanQuery(string $q): string
    {
        $q = strtolower($q);
        $q = preg_replace('/\bkm\s*\d+(?:\s*\.?\s*\d+)?\b/i', ' ', $q) ?? $q;
        $q = preg_replace('/\b(?:no|nomor)\.?\s*\d+\b/i', ' ', $q) ?? $q;
        $q = preg_replace('/\b(jalan|jl\.?|jln\.?|jenderal|dr\.?|rt|rw)\b/i', ' ', $q) ?? $q;
        $q = preg_replace('/[,\s]+/', ' ', $q) ?? $q;
        return trim($q);
    }

    /**
     * Query sebenarnya ke Nominatim.
     */
    protected function request(string $q): ?array
    {
        try {
            $response = Http::timeout(7)
                ->withHeaders([
                    'User-Agent' => 'E-Zakat-Banjarbaru/1.0 (kontak: admin@ezakat.net.id)',
                    'Accept' => 'application/json',
                ])
                ->get($this->searchUrl, [
                    'q' => $q,
                    'format' => 'jsonv2',
                    'limit' => 1,
                    'accept-language' => 'id',
                ]);

            if ($response->failed()) {
                return null;
            }

            $data = $response->json();
            if (empty($data) || !isset($data[0]['lat'], $data[0]['lon'])) {
                return null;
            }

            return [
                'lat' => (float) $data[0]['lat'],
                'lng' => (float) $data[0]['lon'],
                'display_name' => $data[0]['display_name'] ?? '',
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }
}
