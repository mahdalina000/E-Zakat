<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HolidayBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'key', 'name', 'event_date', 'before_days', 'after_days',
        'icon', 'color', 'title', 'text', 'is_active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'before_days' => 'integer',
        'after_days' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Normalisasi nama ikon Font Awesome.
     * Menerima 'star', 'fa-star', 'fa-solid fa-star', 'fas fa-star' → 'fa-solid fa-star'.
     */
    public static function normalizeIcon(?string $raw): string
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return 'fa-solid fa-mosque';
        }

        $styles = ['fa-solid', 'fa-regular', 'fa-light', 'fa-thin', 'fa-brands', 'fa-duotone'];
        $style = null;
        $name = null;

        foreach (preg_split('/\s+/', strtolower($raw)) as $token) {
            if ($token === '') {
                continue;
            }
            if (in_array($token, $styles, true)) {
                $style ??= $token;
                continue;
            }
            if ($token === 'fas') {
                $style ??= 'fa-solid';
                continue;
            }
            if ($token === 'far') {
                $style ??= 'fa-regular';
                continue;
            }
            if ($token === 'fab') {
                $style ??= 'fa-brands';
                continue;
            }
            if ($token === 'fa' || $token === 'fa-classic') {
                continue;
            }
            if (str_starts_with($token, 'fa-')) {
                $name ??= substr($token, 3);
                continue;
            }
            $name ??= $token; // nama tanpa prefix, mis. "star"
        }

        if (! $name) {
            return 'fa-solid fa-mosque';
        }

        return ($style ?? 'fa-solid') . ' fa-' . $name;
    }

    /**
     * Kelas ikon siap pakai untuk elemen <i class="...">.
     */
    public function iconClass(): string
    {
        return self::normalizeIcon($this->icon);
    }
}
