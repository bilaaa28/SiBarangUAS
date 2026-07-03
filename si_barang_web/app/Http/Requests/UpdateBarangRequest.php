<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBarangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_barang' => 'required|string|min:3|max:255',
            'harga_beli' => 'required|numeric|min:1',
            'harga_jual' => 'required|numeric|min:1|gte:harga_beli',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:1000',
            'stok' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_barang.required' => 'Nama Barang wajib diisi.',
            'nama_barang.min' => 'Nama Barang minimal 3 karakter.',
            'harga_beli.required' => 'Modal/Harga Beli wajib diisi.',
            'harga_beli.numeric' => 'Modal harus berupa angka.',
            'harga_beli.min' => 'Modal harus lebih dari 0.',
            'harga_jual.required' => 'Harga Jual wajib diisi.',
            'harga_jual.numeric' => 'Harga Jual harus berupa angka.',
            'harga_jual.gte' => 'Harga Jual tidak boleh lebih kecil dari Modal/Harga Beli.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh bernilai negatif.',
        ];
    }
}
