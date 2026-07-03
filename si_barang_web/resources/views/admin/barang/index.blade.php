@extends('admin.layout')

@section('title', 'Data Barang')
@section('page_title', 'Manajemen Data Barang')

@section('styles')
<style>
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }
    .filter-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        align-items: end;
    }
    .form-group {
        margin-bottom: 0;
    }
    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 6px;
        color: var(--text-secondary);
    }
    .form-input {
        width: 100%;
        padding: 8px 12px;
        background-color: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        color: var(--text-primary);
        font-size: 14px;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--accent);
    }
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 38px;
    }
    .checkbox-group input {
        width: 16px;
        height: 16px;
        cursor: pointer;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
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
    .btn-danger {
        background-color: var(--danger);
        color: var(--text-primary);
    }
    .card-panel {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
    }
    .table-container {
        overflow-x: auto;
    }
    .data-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .data-table th, .data-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-color);
    }
    .data-table th {
        background-color: var(--bg-tertiary);
        font-weight: 600;
        font-size: 13px;
        color: var(--text-secondary);
    }
    .data-table td {
        font-size: 14px;
    }
    .badge-stock {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-ok {
        background-color: rgba(16, 185, 129, 0.15);
        color: var(--success);
    }
    .badge-low {
        background-color: rgba(239, 68, 68, 0.15);
        color: var(--danger);
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.6; }
        100% { opacity: 1; }
    }
    .actions-cell {
        display: flex;
        gap: 8px;
    }
    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
    }
    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 24px;
        color: var(--text-secondary);
        font-size: 14px;
    }
    .pagination-links {
        display: flex;
        gap: 8px;
    }
    .pagination-links a, .pagination-links span {
        padding: 8px 12px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        text-decoration: none;
        color: var(--text-secondary);
        background-color: var(--bg-primary);
    }
    .pagination-links .active {
        background-color: var(--accent);
        color: var(--text-primary);
        border-color: var(--accent);
    }
</style>
@endsection

@section('content')
<div class="toolbar">
    <h3 style="font-size: 18px; font-weight: 600;">Daftar Barang</h3>
    <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">➕ Tambah Barang</a>
</div>

<!-- Pencarian dan Filter -->
<div class="filter-card">
    <form action="{{ route('admin.barang.index') }}" method="GET" class="filter-form">
        <div class="form-group">
            <label class="form-label" for="search">Cari Nama / Kode</label>
            <input class="form-input" type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari barang...">
        </div>

        <div class="form-group">
            <label class="form-label" for="kategori_id">Kategori</label>
            <select class="form-input" name="kategori_id" id="kategori_id">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label" for="harga_min">Harga Min (Rp)</label>
            <input class="form-input" type="number" name="harga_min" id="harga_min" value="{{ request('harga_min') }}" placeholder="0">
        </div>

        <div class="form-group">
            <label class="form-label" for="harga_max">Harga Max (Rp)</label>
            <input class="form-input" type="number" name="harga_max" id="harga_max" value="{{ request('harga_max') }}" placeholder="9999999">
        </div>

        <div class="form-group checkbox-group">
            <input type="checkbox" name="stok_rendah" id="stok_rendah" value="1" {{ request('stok_rendah') ? 'checked' : '' }}>
            <label for="stok_rendah" style="cursor: pointer; font-size: 14px;">Stok Rendah (≤ 5)</label>
        </div>

        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary btn-sm" style="height: 38px;">🔍 Cari</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary btn-sm" style="height: 38px; display: inline-flex; align-items: center; justify-content: center;">🔄 Reset</a>
        </div>
    </form>
</div>

<!-- Tabel Data Barang -->
<div class="card-panel">
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Modal (Beli)</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $b)
                    <tr>
                        <td><code style="color: var(--accent); font-weight: 600;">{{ $b->kode_barang }}</code></td>
                        <td><strong>{{ $b->nama_barang }}</strong></td>
                        <td><span style="color: var(--text-secondary);">{{ $b->kategori->nama_kategori }}</span></td>
                        <td>Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            @if($b->stok <= 5)
                                <span class="badge-stock badge-low">⚠️ {{ $b->stok }} (Kritis)</span>
                            @else
                                <span class="badge-stock badge-ok">{{ $b->stok }}</span>
                            @endif
                        </td>
                        <td style="color: var(--text-secondary);">{{ $b->satuan }}</td>
                        <td>
                            <div class="actions-cell">
                                <a href="{{ route('admin.barang.edit', $b->id) }}" class="btn btn-secondary btn-sm">✏️ Edit</a>
                                <form action="{{ route('admin.barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--text-secondary); padding: 40px;">Tidak ada data barang yang sesuai kriteria filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($barangs->hasPages())
        <div class="pagination">
            <div>
                Menampilkan {{ $barangs->firstItem() ?? 0 }} - {{ $barangs->lastItem() ?? 0 }} dari {{ $barangs->total() }} barang
            </div>
            <div class="pagination-links">
                {{ $barangs->links('pagination::simple-bootstrap-4') }}
            </div>
        </div>
    @endif
</div>
@endsection