<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class EventFormRequest extends FormRequest
{
    /**
     * Menentukan apakah user boleh mengakses request ini.
     */
    public function authorize(): bool
    {
        // Sementara semua user yang sudah login boleh.
        // Nanti bisa diganti menjadi pengecekan role admin.
        return Auth::check();
    }

    /**
     * Aturan validasi input.
     */
    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | DATA EVENT
            |--------------------------------------------------------------------------
            */

            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'required',
                'string',
            ],

            'lokasi' => [
                'required',
                'string',
                'max:255',
            ],

            'kategori_id' => [
                'required',
                'exists:kategoris,id',
            ],

            'tanggal_waktu' => [
                'required',
                'date',
                'after:now',
            ],

            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

'gambar_crop' => 'nullable|string',

            /*
            |--------------------------------------------------------------------------
            | DATA TIKET
            |--------------------------------------------------------------------------
            */

            'tikets' => [
                'required',
                'array',
                'min:1',
            ],

            'tikets.*.id' => [
                'nullable',
                'exists:tikets,id',
            ],

            'tikets.*.tipe' => [
                'required',
                'in:reguler,premium',
            ],

            'tikets.*.harga' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tikets.*.stok' => [
                'required',
                'integer',
                'min:0',
            ],

        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | EVENT
            |--------------------------------------------------------------------------
            */

            'judul.required' => 'Judul event wajib diisi.',
            'judul.max' => 'Judul event maksimal 255 karakter.',

            'deskripsi.required' => 'Deskripsi event wajib diisi.',

            'lokasi.required' => 'Lokasi event wajib diisi.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',

            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',

            'tanggal_waktu.required' => 'Tanggal dan waktu event wajib diisi.',
            'tanggal_waktu.date' => 'Format tanggal tidak valid.',
            'tanggal_waktu.after' => 'Tanggal event harus setelah waktu sekarang.',

            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar hanya boleh JPG, JPEG atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',

            /*
            |--------------------------------------------------------------------------
            | TIKET
            |--------------------------------------------------------------------------
            */

            'tikets.required' => 'Minimal harus memiliki satu tiket.',
            'tikets.array' => 'Format data tiket tidak valid.',
            'tikets.min' => 'Minimal terdapat satu tiket.',

            'tikets.*.id.exists' => 'ID tiket tidak ditemukan.',

            'tikets.*.tipe.required' => 'Tipe tiket wajib dipilih.',
            'tikets.*.tipe.in' => 'Tipe tiket hanya boleh Reguler atau Premium.',

            'tikets.*.harga.required' => 'Harga tiket wajib diisi.',
            'tikets.*.harga.numeric' => 'Harga tiket harus berupa angka.',
            'tikets.*.harga.min' => 'Harga tiket tidak boleh kurang dari 0.',

            'tikets.*.stok.required' => 'Stok tiket wajib diisi.',
            'tikets.*.stok.integer' => 'Stok tiket harus berupa angka.',
            'tikets.*.stok.min' => 'Stok tiket tidak boleh kurang dari 0.',
        ];
    }
}