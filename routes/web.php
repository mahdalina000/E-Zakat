<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminBaznasController;
use App\Http\Controllers\BerasPriceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackAdminController;
use App\Http\Controllers\HolidayBannerAdminController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\UserFeedbackController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ZakatRequestController;
use App\Http\Controllers\SkmController;
use App\Http\Controllers\UsulZakatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'))->name('welcome')->middleware('throttle:web');
Route::get('/beranda', function () {
    $holidayBanners = \Illuminate\Support\Facades\Cache::remember('beranda_banners', 900, function () {
        return \App\Models\HolidayBanner::where('is_active', true)
        ->orderBy('event_date')->get()
        ->map(fn ($b) => [
            'key' => $b->key,
            'name' => $b->name,
            'year' => (int) $b->event_date->format('Y'),
            'month' => (int) $b->event_date->format('n'),
            'day' => (int) $b->event_date->format('j'),
            'before' => $b->before_days,
            'after' => $b->after_days,
            'icon' => \App\Models\HolidayBanner::normalizeIcon($b->icon),
            'color' => strtolower((string) $b->color),
            'title' => $b->title,
            'text' => $b->text,
        ])->values()->all();
    });
    return view('beranda', compact('holidayBanners'));
})->name('beranda');
Route::get('/kalkulator', fn () => view('kalkulator', ['hargaBeras' => \App\Models\BerasPrice::currentPrice()]))->name('kalkulator')->middleware('throttle:web');
Route::get('/direktori', function () {
    $locations = \App\Models\Location::where('is_active', true)
        ->where('type', '!=', 'warga')
        ->orderBy('type')->orderBy('name')->get();

    $spots = \Illuminate\Support\Facades\Cache::remember('direktori_spots', 600, function () use ($locations) {
        $spots = $locations->map(fn ($l) => [
            'id' => $l->id,
            'cat' => $l->type,
            'name' => $l->name,
            'addr' => $l->address,
            'lat' => (float) $l->latitude,
            'lng' => (float) $l->longitude,
            'tel' => $l->phone ?? '-',
            'jam' => $l->opening_hours ?? '-',
            'ket' => $l->description ?? '',
            'wil' => $l->kelurahan . ', ' . $l->kecamatan,
        ])->values()->all();

        // Warga terverifikasi admin (kategori disahkan) — otomatis tampil di peta
        $wargaVerified = \App\Models\WargaProfile::with('user')
            ->where('category_approved', true)
            ->whereNotNull('location_id')
            ->with('location')
            ->get()
            ->filter(fn ($w) => $w->location)
            ->map(fn ($w) => [
                'id' => 9000 + $w->id,
                'cat' => 'warga',
                'name' => 'Warga: ' . ($w->user->name ?? 'Penerima'),
                'addr' => $w->location->address,
                'lat' => (float) $w->location->latitude,
                'lng' => (float) $w->location->longitude,
                'tel' => '-',
                'jam' => '-',
                'ket' => ($w->kategoriLabel() ?? ''),
                'wil' => $w->location->kelurahan . ', ' . $w->location->kecamatan,
            ])->values()->all();

        $spots = array_merge($spots, $wargaVerified);

        // Usul zakat terverifikasi admin — otomatis tampil di peta
        $proposalsVerified = \App\Models\ZakatProposal::where('status', 'verified')
            ->whereNotNull('latitude')->whereNotNull('longitude')
            ->get()
            ->map(fn ($pr) => [
                'id' => 19000 + $pr->id,
                'cat' => 'usul',
                'name' => 'Usulan Warga: ' . $pr->warga_name,
                'addr' => $pr->address ?? '-',
                'lat' => (float) $pr->latitude,
                'lng' => (float) $pr->longitude,
                'tel' => $pr->phone ?? '-',
                'jam' => '-',
                'ket' => $pr->description ?? '',
                'wil' => ($pr->kelurahan ? $pr->kelurahan . ', ' : '') . ($pr->kecamatan ?? ''),
            ])->values()->all();

        return array_merge($spots, $proposalsVerified);
    });

    return view('direktori', ['locations' => $locations, 'spots' => collect($spots)]);
})->middleware('throttle:web')->name('direktori');
Route::get('/panduan', fn () => view('panduan'))->name('panduan')->middleware('throttle:web');
Route::get('/kuis-zakat', fn () => view('kuis-zakat'))->name('kuis-zakat')->middleware('throttle:web');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->middleware('auth')->name('notifications.index');
Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'readAll'])->middleware('auth')->name('notifications.read-all');

Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('language.switch');

Route::get('/skm', [\App\Http\Controllers\SkmController::class, 'index'])->middleware('auth')->name('skm.index');
Route::post('/skm', [\App\Http\Controllers\SkmController::class, 'store'])->middleware('auth')->name('skm.store');
Route::get('/admin/skm', [\App\Http\Controllers\SkmController::class, 'adminSummary'])->middleware(['auth', 'role:admin'])->name('admin.skm');

Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->middleware('auth')->name('settings.index');
Route::post('/settings/locale', [\App\Http\Controllers\SettingsController::class, 'updateLocale'])->middleware('auth')->name('settings.locale');
Route::post('/settings/profile', [\App\Http\Controllers\SettingsController::class, 'updateProfile'])->middleware('auth')->name('settings.profile');
Route::post('/settings/password', [\App\Http\Controllers\SettingsController::class, 'updatePassword'])->middleware('auth')->name('settings.password');
Route::post('/settings/avatar', [\App\Http\Controllers\SettingsController::class, 'updateAvatar'])->middleware('auth')->name('settings.avatar');
Route::delete('/settings/avatar', [\App\Http\Controllers\SettingsController::class, 'removeAvatar'])->middleware('auth')->name('settings.avatar.remove');
Route::post('/settings/notifications', [\App\Http\Controllers\SettingsController::class, 'updateNotifications'])->middleware('auth')->name('settings.notifications');

/*
|--------------------------------------------------------------------------
| Dashboard (terautentikasi) — redirect otomatis sesuai role
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'throttle:web'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User — Profil & Kelola Zakat
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
        Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
        Route::post('/records', [UserProfileController::class, 'storeRecord'])->name('records.store');
        Route::put('/records/{record}', [UserProfileController::class, 'updateRecord'])->name('records.update');
        Route::delete('/records/{record}', [UserProfileController::class, 'destroyRecord'])->name('records.destroy');
        Route::get('/waris', fn () => redirect('/user/calculators?tab=wariq'))->name('waris');
        Route::get('/histories', [UserProfileController::class, 'histories'])->name('histories');
        Route::delete('/histories/{history}', [UserProfileController::class, 'destroyHistory'])->name('histories.destroy');
        Route::get('/export', [UserProfileController::class, 'export'])->name('export');

        // Kritik & Saran
        Route::get('/feedback', [UserFeedbackController::class, 'index'])->name('feedback');
        Route::post('/feedback', [UserFeedbackController::class, 'store'])->name('feedback.store');
        Route::delete('/feedback/{feedback}', [UserFeedbackController::class, 'destroy'])->name('feedback.destroy');

        // Ajukan hitung zakat (masyarakat → admin)
        Route::get('/zakat-request', [ZakatRequestController::class, 'index'])->name('zakat-request');
        Route::post('/zakat-request', [ZakatRequestController::class, 'store'])->name('zakat-request.store');
        Route::delete('/zakat-request/{zakatRequest}', [ZakatRequestController::class, 'destroy'])->name('zakat-request.destroy');
        // Usul zakat (user melaporkan warga yang memerlukan zakat → admin)
        Route::get('/usul-zakat', [UsulZakatController::class, 'index'])->name('usul-zakat');
        Route::post('/usul-zakat', [UsulZakatController::class, 'store'])->name('usul-zakat.store');
        // Hub kalkulator (semua kalkulator dalam satu halaman, hasil disimpan ke riwayat)
        Route::get('/calculators', [UserProfileController::class, 'calculators'])->name('calculators');
        Route::post('/calculators/{type}', [UserProfileController::class, 'saveCalculation'])->name('calculators.save');
        Route::post('/calculators/{type}/calculate', [UserProfileController::class, 'calculate'])->name('calculators.calculate');
    });

    // Admin UPZ / BAZNAS — Kelola warga & penerima zakat
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/baznas', [AdminBaznasController::class, 'index'])->name('baznas');
        Route::post('/warga', [AdminBaznasController::class, 'storeWarga'])->name('warga.store');
        Route::get('/warga/{user}', [AdminBaznasController::class, 'showWarga'])->name('warga.show');
        Route::get('/warga/{user}/edit', [AdminBaznasController::class, 'editWarga'])->name('warga.edit');
        Route::put('/warga/{user}', [AdminBaznasController::class, 'updateWarga'])->name('warga.update');
        Route::post('/warga/{user}/verify', [AdminBaznasController::class, 'approveWarga'])->name('warga.verify');
        Route::get('/export', [AdminBaznasController::class, 'export'])->name('export');
        // Usul zakat — verifikasi admin (admin menandai lokasi via peta)
        Route::get('/usul-zakat', [UsulZakatController::class, 'adminIndex'])->name('usul-zakat');
        Route::get('/usul-zakat/{proposal}', [UsulZakatController::class, 'show'])->name('usul-zakat.show');
        Route::post('/usul-zakat/{proposal}/verify', [UsulZakatController::class, 'verify'])->name('usul-zakat.verify');
        Route::post('/usul-zakat/{proposal}/reject', [UsulZakatController::class, 'reject'])->name('usul-zakat.reject');
        // Export rekap SKM
        Route::get('/skm/export', [SkmController::class, 'export'])->name('skm.export');
        Route::get('/settings', [AdminBaznasController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminBaznasController::class, 'updateSettings'])->name('settings.update');

        // Lokasi (existing)
        Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
        Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
        Route::post('/locations/geocode', [LocationController::class, 'geocode'])->name('locations.geocode');
        Route::get('/locations/{location}/edit', [LocationController::class, 'edit'])->name('locations.edit');
        Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
        Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');
        Route::get('/beras', [BerasPriceController::class, 'index'])->name('beras.index');
        Route::post('/beras', [BerasPriceController::class, 'update'])->name('beras.update');

        // Masukan warga (kritik & saran)
        Route::get('/feedback', [FeedbackAdminController::class, 'index'])->name('feedback');
        Route::post('/feedback/{feedback}/read', [FeedbackAdminController::class, 'markRead'])->name('feedback.read');
        Route::delete('/feedback/{feedback}', [FeedbackAdminController::class, 'destroy'])->name('feedback.destroy');

        // Pengajuan hitung zakat dari masyarakat
        Route::get('/zakat-requests', [ZakatRequestController::class, 'adminIndex'])->name('zakat-requests');
        Route::post('/zakat-requests/{zakatRequest}/verify', [ZakatRequestController::class, 'verify'])->name('zakat-requests.verify');
        Route::post('/zakat-requests/{zakatRequest}/calculate', [ZakatRequestController::class, 'calculate'])->name('zakat-requests.calculate');
        Route::post('/zakat-requests/{zakatRequest}/reject', [ZakatRequestController::class, 'reject'])->name('zakat-requests.reject');
        Route::match(['get', 'post'], '/waris-calculator', [ZakatRequestController::class, 'adminWarisCalculator'])->name('waris-calculator');
    });

    // Banner hari besar keagamaan — khusus Super Admin
    // (terpisah dari grup admin agar hanya Super Admin yang bisa membuat/mengedit)
    Route::middleware('role:super_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/holidays', [HolidayBannerAdminController::class, 'index'])->name('holidays.index');
        Route::post('/holidays', [HolidayBannerAdminController::class, 'store'])->name('holidays.store');
        Route::put('/holidays/{banner}', [HolidayBannerAdminController::class, 'update'])->name('holidays.update');
        Route::post('/holidays/{banner}/toggle', [HolidayBannerAdminController::class, 'toggle'])->name('holidays.toggle');
        Route::delete('/holidays/{banner}', [HolidayBannerAdminController::class, 'destroy'])->name('holidays.destroy');
    });

    // Super Admin — Pemko Banjarbaru
    Route::middleware('role:super_admin')->prefix('super')->name('super.')->group(function () {
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
        Route::post('/users', [SuperAdminController::class, 'store'])->name('users.store');
        Route::get('/locations', [SuperAdminController::class, 'locations'])->name('locations');
        Route::get('/activity', [SuperAdminController::class, 'activity'])->name('activity');
    Route::get('/settings', [SuperAdminController::class, 'settings'])->name('settings');
        Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
        Route::get('/locations/{location}/edit', [LocationController::class, 'edit'])->name('locations.edit');
        Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
        Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');

        // Masukan warga
        Route::get('/feedback', [FeedbackAdminController::class, 'index'])->name('feedback');
        Route::post('/feedback/{feedback}/read', [FeedbackAdminController::class, 'markRead'])->name('feedback.read');
        Route::delete('/feedback/{feedback}', [FeedbackAdminController::class, 'destroy'])->name('feedback.destroy');
    });
});
