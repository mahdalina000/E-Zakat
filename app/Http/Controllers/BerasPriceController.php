<?php

namespace App\Http\Controllers;

use App\Models\BerasPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class BerasPriceController extends Controller
{
    public function index()
    {
        $current = BerasPrice::current();
        $history = BerasPrice::with('updater')->latest('id')->paginate(10);
        return view('dashboard.admin-beras', compact('current', 'history'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'price' => ['required', 'integer', 'min:5000', 'max:100000'],
            'note' => ['nullable', 'string', 'max:200'],
        ], [
            'price.required' => __('Harga wajib diisi.'),
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => __('Harga minimal Rp5.000/kg — periksa kembali, tampaknya tidak valid.'),
            'price.max' => __('Harga maksimal Rp100.000/kg — periksa kembali, tampaknya tidak valid.'),
        ]);

        BerasPrice::create([
            'price' => $data['price'],
            'note' => $data['note'] ?? 'Pembaruan harga',
            'updated_by' => Auth::id(),
        ]);

        Cache::forget('beras_price_value'); // buang cache harga lama

        return redirect()->route('admin.beras.index')->with('success', __('Harga Beras Banjar berhasil diperbarui menjadi Rp') . number_format($data['price'], 0, ',', '.') . '/kg.');
    }
}
