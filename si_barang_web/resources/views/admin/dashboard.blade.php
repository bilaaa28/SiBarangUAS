@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Inventori')

@section('styles')
<style>
    .grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }
    .card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }
    .icon-blue {
        background-color: rgba(14, 165, 233, 0.15);
        color: var(--accent);
    }
    .icon-green {
        background-color: rgba(16, 185, 129, 0.15);
        color: var(--success);
    }
    .icon-red {
        background-color: rgba(239, 68, 68, 0.15);
        color: var(--danger);
    }
    .card-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .card-info p {
        color: var(--text-secondary);
        font-size: 14px;
    }
    .welcome-banner {
        background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 40px;
        margin-bottom: 40px;
    }
    .welcome-banner h1 {
        font-size: 32px;
        margin-bottom: 12px;
    }
    .welcome-banner p {
        color: var(--text-secondary);
        font-size: 16px;
        max-width: 600px;
        line-height: 1.6;
    }
</style>
@endsection

@section('content')
<div class="welcome-banner">
    <h1>Selamat Datang Kembali, Admin! 👋</h1>
    <p>SiBarang memudahkan Anda mengelola data barang, memantau level stok minimum secara real-time, dan mengorganisir kategori produk dalam satu dasbor yang efisien.</p>
</div>

<div class="grid-container">
    <!-- Card 1 -->
    <div class="card">
        <div class="card-icon icon-blue">📦</div>
        <div class="card-info">
            <h3>{{ $totalBarang }}</h3>
            <p>Total Barang Terdaftar</p>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="card">
        <div class="card-icon icon-green">🏷️</div>
        <div class="card-info">
            <h3>{{ $totalKategori }}</h3>
            <p>Total Kategori Produk</p>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="card">
        <div class="card-icon icon-red">⚠️</div>
        <div class="card-info">
            <h3>{{ $stokRendah }}</h3>
            <p>Barang Stok Rendah (≤ 5)</p>
        </div>
    </div>
</div>
@endsection