<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Inventori Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0b0f19;
            --bg-secondary: #151c2c;
            --bg-tertiary: #1f293d;
            --accent: #0ea5e9;
            --accent-hover: #0284c7;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: #334155;
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #10b981;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }
        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background-color: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            padding: 24px;
            flex-shrink: 0;
        }
        .logo {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo span {
            color: var(--accent);
        }
        .menu-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }
        .menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .menu-item a:hover, .menu-item.active a {
            color: var(--text-primary);
            background-color: var(--bg-tertiary);
        }
        .menu-item.active a {
            border-left: 4px solid var(--accent);
            border-radius: 4px 8px 8px 4px;
        }
        .logout-btn {
            margin-top: auto;
            border: none;
            background: none;
            width: 100%;
            cursor: pointer;
            text-align: left;
        }
        .main-container {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            height: 70px;
            background-color: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
        }
        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .avatar {
            width: 36px;
            height: 36px;
            background-color: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--bg-primary);
        }
        .content-area {
            padding: 40px;
            flex-grow: 1;
            overflow-y: auto;
        }
        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        .alert-success {
            background-color: rgba(16, 185, 129, 0.15);
            border: 1px solid var(--success);
            color: var(--success);
        }
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: var(--danger);
        }
        @media (max-width: 1024px) {
            .sidebar {
                width: 220px;
                padding: 16px;
            }
            .logo {
                margin-bottom: 30px;
            }
            .topbar {
                padding: 0 24px;
            }
            .content-area {
                padding: 24px;
            }
        }
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 12px 24px;
            }
            .logo {
                margin-bottom: 0;
            }
            .menu-list {
                flex-direction: row;
                gap: 12px;
                margin-left: 24px;
            }
            .logout-btn {
                margin-top: 0;
                width: auto;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <span>📦</span> SiBarang</span>
        </div>
        <ul class="menu-list">
            <li class="menu-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">📊 Dasbor</a>
            </li>
            <li class="menu-item {{ Request::routeIs('admin.barang.*') ? 'active' : '' }}">
                <a href="{{ route('admin.barang.index') }}">📦 Data Barang</a>
            </li>
            <li class="menu-item {{ Request::routeIs('admin.kategori.*') ? 'active' : '' }}">
                <a href="{{ route('admin.kategori.index') }}">🏷️ Kategori</a>
            </li>
        </ul>
        <form action="{{ route('admin.logout') }}" method="POST" class="logout-btn">
            @csrf
            <li class="menu-item">
                <a href="#" onclick="this.closest('form').submit(); return false;" style="color: var(--danger);">🚪 Keluar</a>
            </li>
        </form>
    </aside>
    <div class="main-container">
        <header class="topbar">
            <h2>@yield('page_title', 'Inventori')</h2>
            <div class="admin-info">
                <span style="color: var(--text-secondary);">Halo, <strong>Admin</strong></span>
                <div class="avatar">A</div>
            </div>
        </header>
        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success">
                    ✓ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    ⚠ {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @yield('scripts')
</body>
</html>