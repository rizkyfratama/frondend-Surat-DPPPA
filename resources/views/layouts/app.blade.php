<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #ef4444;
            --danger-dark: #dc2626;
            --warning: #f59e0b;
            --warning-dark: #d97706;
            --gray: #f4f6f9;
            --dark: #374151;
        }

        body {
            font-family: "Inter", "Segoe UI", Tahoma, sans-serif;
            background: var(--gray);
            margin: 0;
            color: var(--dark);
        }

        /* Navbar */
        nav {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            padding: 0 24px;
        }
        nav .container {
            max-width: 1250px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
        }
        nav .logo {
            font-weight: 700;
            font-size: 20px;
            color: var(--primary);
            letter-spacing: -0.5px;
        }
        nav .menu a {
            text-decoration: none;
            padding: 10px 18px;
            font-weight: 600;
            font-size: 14px;
            color: var(--dark);
            border-radius: 8px;
            transition: all 0.25s ease-in-out;
        }
        nav .menu a.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 2px 6px rgba(37,99,235,0.3);
        }
        nav .menu a:hover {
            background: #eff6ff;
            color: var(--primary-dark);
        }
        nav .user {
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        nav .user button {
            margin-left: 12px;
            padding: 7px 14px;
            background: var(--danger);
            border: none;
            color: #fff;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.25s;
        }
        nav .user button:hover {
            background: var(--danger-dark);
            box-shadow: 0 2px 8px rgba(239,68,68,0.35);
        }

        /* Konten */
        main {
            max-width: 1250px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }
        main h1 {
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: 700;
            color: var(--primary-dark);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        th {
            text-align: left;
            padding: 14px 18px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            color: #6b7280;
        }
        td {
            background: #ffffff;
            padding: 14px 18px;
            font-size: 14px;
            color: var(--dark);
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        tr {
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            border-radius: 8px;
        }
        tr td:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }
        tr td:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        /* Buttons */
        .btn {
            padding: 7px 14px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.25s;
        }
        .btn-add {
            background: var(--primary);
            color: #fff;
            margin-bottom: 20px;
            float: right;
        }
        .btn-add:hover {
            background: var(--primary-dark);
            box-shadow: 0 3px 10px rgba(37,99,235,0.35);
        }
        .btn-edit {
            background: var(--warning);
            color: #fff;
            margin-right: 6px;
        }
        .btn-edit:hover {
            background: var(--warning-dark);
            box-shadow: 0 2px 8px rgba(245,158,11,0.35);
        }
        .btn-delete {
            background: var(--danger);
            color: #fff;
        }
        .btn-delete:hover {
            background: var(--danger-dark);
            box-shadow: 0 2px 8px rgba(239,68,68,0.35);
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav>
        <div class="container">
            <div class="logo">
                {{ config('app.name', 'Laravel') }}
            </div>
            <div class="menu">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
                <a href="{{ route('surat-masuk.index') }}" class="{{ request()->routeIs('surat-masuk.*') ? 'active' : '' }}">📥 Surat Masuk</a>
                <a href="{{ route('surat-keluar.index') }}" class="{{ request()->routeIs('surat-keluar.*') ? 'active' : '' }}">📤 Surat Keluar</a>
            </div>
            <div class="user">
                👤 {{ Auth::user()->name }}
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- Konten --}}
    <main>
        @yield('content')
    </main>

</body>
</html>
