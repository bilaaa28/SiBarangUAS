@extends('admin.layout')

@section('title', 'Kategori')
@section('page_title', 'Manajemen Kategori')

@section('styles')
<style>
    .kategori-layout {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 32px;
        align-items: start;
    }
    .card-panel {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
    }
    .panel-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
    }
    .form-group {
        margin-bottom: 16px;
    }
    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 6px;
        color: var(--text-secondary);
    }
    .form-input {
        width: 100%;
        padding: 10px 14px;
        background-color: var(--bg-primary);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        color: var(--text-primary);
        font-size: 14px;
        transition: all 0.2s ease;
    }
    .form-input:focus {
        outline: none;
        border-color: var(--accent);
    }
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s ease;
        border: none;
    }
    .btn-primary {
        background-color: var(--accent);
        color: var(--text-primary);
    }
    .btn-primary:hover {
        background-color: var(--accent-hover);
    }
    .btn-danger {
        background-color: var(--danger);
        color: var(--text-primary);
    }
    .btn-secondary {
        background-color: var(--bg-tertiary);
        color: var(--text-secondary);
    }
    .btn-secondary:hover {
        color: var(--text-primary);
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
        font-size: 14px;
        color: var(--text-secondary);
    }
    .data-table td {
        font-size: 15px;
    }
    .badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        background-color: rgba(14, 165, 233, 0.15);
        color: var(--accent);
    }
    .actions-cell {
        display: flex;
        gap: 8px;
    }
    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
    }
    .error-msg {
        color: var(--danger);
        font-size: 12px;
        margin-top: 4px;
    }

    @media (max-width: 1024px) {
        .kategori-layout {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="kategori-layout">
    <!-- Panel Form (Tambah / Edit Kategori) -->
    <div class="card-panel">
        <h3 class="panel-title" id="form-title">Tambah Kategori Baru</h3>
        <form id="kategori-form" action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            
            <div class="form-group">
                <label class="form-label" for="nama_kategori">Nama Kategori</label>
                <input class="form-input" type="text" name="nama_kategori" id="nama_kategori" required placeholder="Elektronik, Pakaian, Makanan, dll.">
                @error('nama_kategori')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi (Opsional)</label>
                <textarea class="form-input" name="deskripsi" id="deskripsi" rows="4" placeholder="Keterangan singkat kategori..."></textarea>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" id="btn-submit">💾 Simpan Kategori</button>
                <button type="button" class="btn btn-secondary" id="btn-cancel" style="display: none;" onclick="resetForm()">Batal</button>
            </div>
        </form>
    </div>

    <!-- Panel Tabel Kategori -->
    <div class="card-panel">
        <h3 class="panel-title">Daftar Kategori Terdaftar</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 120px;">Jumlah Barang</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $k)
                        <tr>
                            <td>{{ $k->id }}</td>
                            <td><strong>{{ $k->nama_kategori }}</strong></td>
                            <td style="color: var(--text-secondary);">{{ $k->deskripsi ?? '-' }}</td>
                            <td><span class="badge">{{ $k->barangs_count }} barang</span></td>
                            <td>
                                <div class="actions-cell">
                                    <button class="btn btn-secondary btn-sm" onclick="editKategori({{ $k->id }}, '{{ addslashes($k->nama_kategori) }}', '{{ addslashes($k->deskripsi) }}')">✏️ Edit</button>
                                    <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 40px;">Belum ada data kategori terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function editKategori(id, nama, deskripsi) {
        document.getElementById('form-title').innerText = 'Ubah Kategori #' + id;
        document.getElementById('nama_kategori').value = nama;
        document.getElementById('deskripsi').value = deskripsi;
        
        const form = document.getElementById('kategori-form');
        form.action = '/admin/kategori/' + id;
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('btn-submit').innerText = '🔄 Perbarui Kategori';
        document.getElementById('btn-cancel').style.display = 'inline-flex';
        
        document.getElementById('nama_kategori').focus();
    }

    function resetForm() {
        document.getElementById('form-title').innerText = 'Tambah Kategori Baru';
        document.getElementById('nama_kategori').value = '';
        document.getElementById('deskripsi').value = '';
        
        const form = document.getElementById('kategori-form');
        form.action = '{{ route('admin.kategori.store') }}';
        document.getElementById('form-method').value = 'POST';
        document.getElementById('btn-submit').innerText = '💾 Simpan Kategori';
        document.getElementById('btn-cancel').style.display = 'none';
    }
</script>
@endsection