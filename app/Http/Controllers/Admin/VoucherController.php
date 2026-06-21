<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    
    public function index()
    {
        $vouchers = Voucher::orderBy('id', 'desc')->paginate(10);
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_voucher' => 'required|string|max:50|unique:vouchers,kode_voucher',
            'tipe' => 'required|in:persen,nominal',
            'nilai' => [
                'required',
                'numeric',
                'gt:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tipe === 'persen' && $value > 100) {
                        $fail('Nilai persentase diskon tidak boleh melebihi 100%.');
                    }
                }
            ],
            'aktif' => 'nullable|boolean',
        ], [
            'kode_voucher.unique' => 'Kode voucher sudah terdaftar di sistem.',
            'nilai.gt' => 'Nilai diskon harus lebih besar dari 0.',
        ]);

        Voucher::create([
            'kode_voucher' => strtoupper($request->kode_voucher),
            'tipe' => $request->tipe,
            'nilai' => $request->nilai,
            'aktif' => $request->has('aktif') ? true : false,
        ]);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil ditambahkan.');
    }


    public function update(Request $request, Voucher $voucher)
    {
        $request->validate([
            'kode_voucher' => [
                'required',
                'string',
                'max:50',
                Rule::unique('vouchers', 'kode_voucher')->ignore($voucher->id),
            ],
            'tipe' => 'required|in:persen,nominal',
            'nilai' => [
                'required',
                'numeric',
                'gt:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tipe === 'persen' && $value > 100) {
                        $fail('Nilai persentase diskon tidak boleh melebihi 100%.');
                    }
                }
            ],
            'aktif' => 'nullable|boolean',
        ], [
            'kode_voucher.unique' => 'Kode voucher sudah terdaftar di sistem.',
            'nilai.gt' => 'Nilai diskon harus lebih besar dari 0.',
        ]);

        $voucher->update([
            'kode_voucher' => strtoupper($request->kode_voucher),
            'tipe' => $request->tipe,
            'nilai' => $request->nilai,
            'aktif' => $request->has('aktif') ? true : false,
        ]);

        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil dihapus.');
    }
}
