@extends('admin.layout')

@section('title', 'Tambah Barang')
@section('page_title', 'Tambah Data Barang')

@section('styles')
<style>
    .form-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 32px;
        max-width: 700px;
        margin: 0 auto;
    }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group.full-width {
        grid-column: span 2;
    }
    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
        color: var(--text-secondary);
    }
    .form-input {
        width: 100%;
        padding: 11px 16px;
        background-color: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        color: var(--text-primary);
        font-size: 15px;
        transition: all 0.2s ease;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--accent);
    }
    .form-input:disabled, .form-input[readonly] {
        background-color: var(--bg-tertiary);
        color: var(--text-secondary);
        cursor: not-allowed;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease;
        border: none;
        text-decoration: none;
    }
    .btn-primary {
        background-color: var(--accent);
        color: var(--text-primary);
    }
    .btn-primary:hover {
        background-color: var(--accent-hover);
    }
    .btn-secondary {
        background-color: var(--bg-tertiary);
        color: var(--text-secondary);
    }
    .btn-secondary:hover {
        color: var(--text-primary);
    }
    .error-msg {
        color: var(--danger);
        font-size: 13px;
        margin-top: 6px;
    }
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-group.full-width {
            grid-column: span 1;
        }
    }
</style>
@endsection

@section('content')
<div class="form-card">
    <form action="{{ route('admin.barang.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <!-- Kode Barang (Readonly / Preview) -->
            <div class="form-group">
                <label class="form-label" for="kode_barang">Kode Barang</label>
                <input class="form-input" type="text" id="kode_barang" readonly placeholder="BRG-XXX (Auto-generate oleh Sistem)">
            </div>

            <!-- Nama Barang -->
            <div class="form-group">
                <label class="form-label" for="nama_barang">Nama Barang</label>
                <input class="form-input" type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang') }}" required placeholder="Contoh: Laptop Asus">
                @error('nama_barang')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Modal / Harga Beli -->
            <div class="form-group">
                <label class="form-label" for="harga_beli">Modal / Harga Beli (Rp)</label>
                <input class="form-input" type="number" name="harga_beli" id="harga_beli" value="{{ old('harga_beli') }}" required min="1" placeholder="Masukkan modal barang">
                @error('harga_beli')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Harga Jual -->
            <div class="form-group">
                <label class="form-label" for="harga_jual">Harga Jual (Rp)</label>
                <input class="form-input" type="number" name="harga_jual" id="harga_jual" value="{{ old('harga_jual') }}" required min="1" placeholder="Masukkan harga jual">
                @error('harga_jual')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label class="form-label" for="kategori_id">Kategori</label>
                <select class="form-input" name="kategori_id" id="kategori_id" required>
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Satuan -->
            <div class="form-group">
                <label class="form-label" for="satuan">Satuan</label>
                <input class="form-input" type="text" name="satuan" id="satuan" value="{{ old('satuan') }}" required placeholder="Contoh: pcs, unit, kg, box">
                @error('satuan')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Stok -->
            <div class="form-group">
                <label class="form-label" for="stok">Stok Awal</label>
                <input class="form-input" type="number" name="stok" id="stok" value="{{ old('stok', 0) }}" required min="0" placeholder="0">
                @error('stok')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <!-- Spacer untuk grid alignment -->
            <div></div>

            <!-- Deskripsi -->
            <div class="form-group full-width">
                <label class="form-label" for="deskripsi">Deskripsi Barang (Opsional)</label>
                <textarea class="form-input" name="deskripsi" id="deskripsi" rows="4" placeholder="Keterangan lengkap detail barang...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 10px; justify-content: flex-end;">
            <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">🔙 Batal</a>
            <button type="submit" class="btn btn-primary">💾 Simpan Data Barang</button>
        </div>
    </form>
</div>
@endsection