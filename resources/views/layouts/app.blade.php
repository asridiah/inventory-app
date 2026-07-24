<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventra Flow</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        :root {
            --ink: #07111f;
            --muted: #64748b;
            --line: #dfe8f2;
            --panel: #ffffff;
            --soft: #f4f8fb;
            --teal: #14b8a6;
            --teal-dark: #0f766e;
            --amber: #f59e0b;
            --rose: #ef4444;
            --blue: #2563eb;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 82% 8%, rgba(20, 184, 166, .12), transparent 26%),
                linear-gradient(180deg, #f8fbff 0%, #edf4f8 100%);
            color: var(--ink);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 292px minmax(0, 1fr);
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 34px 24px;
            background: rgba(255, 255, 255, .86);
            border-right: 1px solid var(--line);
            backdrop-filter: blur(18px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 44px;
        }

        .brand-badge {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            color: #042f2e;
            background: linear-gradient(135deg, #5eead4, #facc15);
            box-shadow: 0 18px 38px rgba(20, 184, 166, .22);
            font-size: 24px;
            font-weight: 900;
        }

        .brand strong {
            display: block;
            font-size: 24px;
            line-height: 1.1;
        }

        .brand span {
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }

        .nav {
            display: grid;
            gap: 8px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
        }

        .nav a {
            display: grid;
            grid-template-columns: 34px 1fr;
            align-items: center;
            gap: 12px;
            min-height: 54px;
            padding: 0 14px;
            border-radius: 8px;
            color: #3d4f68;
            font-size: 17px;
            font-weight: 800;
            transition: .2s ease;
        }

        .nav a:hover,
        .nav a.active {
            color: #042f2e;
            background: linear-gradient(135deg, rgba(94, 234, 212, .32), rgba(250, 204, 21, .24));
            box-shadow: 0 14px 34px rgba(20, 184, 166, .14);
        }

        .nav-icon {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
        }

        .demo-link {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .demo-link a {
            display: block;
            padding: 14px 16px;
            border: 1px solid rgba(245, 158, 11, .35);
            border-radius: 8px;
            color: #b45309;
            background: #fff7ed;
            font-weight: 800;
            text-align: center;
        }

        .logout-box {
            margin-top: 18px;
        }

        .logout-button {
            width: 100%;
            min-height: 48px;
            border: 1px solid rgba(239, 68, 68, .28);
            border-radius: 8px;
            cursor: pointer;
            color: #b91c1c;
            background: #fff1f2;
            font-size: 15px;
            font-weight: 900;
        }

        .logout-button:hover {
            background: #ffe4e6;
        }

        .account {
            margin-top: auto;
            padding-top: 22px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: white;
            background: #0f766e;
            font-weight: 900;
        }

        .account strong {
            display: block;
            font-size: 15px;
        }

        .account small {
            color: var(--muted);
        }

        .main {
            min-width: 0;
            padding: 40px clamp(24px, 4vw, 54px);
        }

        .welcome-alert {
            margin-bottom: 34px;
            padding: 20px 24px;
            border: 1px solid rgba(20, 184, 166, .25);
            border-radius: 8px;
            color: #0f766e;
            background: rgba(204, 251, 241, .5);
            font-size: 18px;
            font-weight: 700;
        }

        .page-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 22px;
            margin-bottom: 30px;
        }

        .eyebrow {
            color: var(--teal-dark);
            font-size: 13px;
            font-weight: 900;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .page-head h1 {
            margin-top: 12px;
            font-size: clamp(36px, 4vw, 58px);
            line-height: 1;
            letter-spacing: 0;
        }

        .head-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .button,
        button.button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 12px 18px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            color: #042f2e;
            background: linear-gradient(135deg, #5eead4, #facc15);
            font-weight: 900;
            font-size: 15px;
            box-shadow: 0 14px 32px rgba(20, 184, 166, .18);
            transition: .2s ease;
        }

        .button:hover,
        button.button:hover {
            transform: translateY(-2px);
        }

        .button.secondary {
            color: #0f172a;
            background: #ffffff;
            border: 1px solid var(--line);
            box-shadow: none;
        }

        .content {
            min-width: 0;
        }

        .grid {
            display: grid;
            gap: 22px;
        }

        .grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel);
            box-shadow: 0 18px 42px rgba(15, 23, 42, .06);
        }

        .card-pad {
            padding: 24px;
        }

        .stat-card {
            min-height: 148px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-card h5 {
            color: #64748b;
            font-size: 14px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .stat-card h2 {
            font-size: 38px;
            line-height: 1;
        }

        .stat-card strong {
            color: var(--teal-dark);
            font-size: 13px;
        }

        .stat-card.warning {
            border-color: rgba(239, 68, 68, .25);
        }

        .stat-card.warning h2,
        .stat-card.warning strong {
            color: var(--rose);
        }

        .section-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(360px, .9fr);
            gap: 24px;
            margin-top: 24px;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .section-title h2 {
            font-size: 26px;
        }

        .section-title a {
            color: var(--teal-dark);
            font-weight: 800;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 800;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--line);
            border-radius: 8px;
            outline: none;
            background: #fbfdff;
            color: var(--ink);
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
        }

        input:focus,
        textarea:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(20, 184, 166, .12);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: white;
        }

        th,
        td {
            padding: 15px 18px;
            text-align: left;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }

        th {
            color: #607089;
            background: #f6f8fb;
            font-size: 13px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #fbfefd;
        }

        .badge-success,
        .badge-danger {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 900;
        }

        .badge-success {
            color: #0f766e;
            background: #ccfbf1;
        }

        .badge-danger {
            color: #b91c1c;
            background: #fee2e2;
        }

        .delete-btn {
            border: 0;
            border-radius: 8px;
            padding: 9px 12px;
            cursor: pointer;
            color: #991b1b;
            background: #fee2e2;
            font-weight: 800;
        }

        .footer {
            padding: 32px 0 8px;
            color: var(--muted);
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 980px) {
            .app-shell {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                height: auto;
            }

            .nav {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 28px 18px;
            }

            .page-head,
            .section-grid {
                display: block;
            }

            .head-actions,
            .section-grid > * + * {
                margin-top: 18px;
            }

            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 620px) {
            .nav {
                grid-template-columns: 1fr;
            }

            .brand strong {
                font-size: 21px;
            }

            th,
            td {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-badge">IF</div>
                <div>
                    <strong>Inventra Flow</strong>
                    <span>Inventory Center</span>
                </div>
            </div>

            <nav class="nav">
                <a class="active" href="{{ route('inventory.index') }}">
                    <span class="nav-icon">#</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('inventory.index') }}">
                    <span class="nav-icon">[]</span>
                    <span>Barang</span>
                </a>
                <a href="{{ route('notifications.index') }}">
                    <span class="nav-icon">!</span>
                    <span>Notifikasi</span>
                </a>
                <a href="{{ route('communications.index') }}">
                    <span class="nav-icon">@</span>
                    <span>Pesan Tim</span>
                </a>
                <a href="{{ route('reports.index') }}">
                    <span class="nav-icon">%</span>
                    <span>Laporan</span>
                </a>
            </nav>

            <div class="demo-link">
                <a href="{{ route('login') }}">Kembali ke Login</a>
            </div>

            <form class="logout-box" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-button" type="submit">Logout</button>
            </form>

            <div class="account">
                <div class="avatar">A</div>
                <div>
                    <strong>Admin Inventra</strong>
                    <small>admin@inventory.test</small>
                </div>
            </div>
        </aside>

        <main class="main">
            <div class="welcome-alert">Selamat datang kembali, Admin Inventra. Dashboard siap membantu pantau stok hari ini.</div>

            <div class="page-head">
                <div>
                    <div class="eyebrow">Inventory Control Panel</div>
                    <h1>@yield('page_title', 'Dashboard Inventaris')</h1>
                </div>

                <div class="head-actions">
                    <a class="button secondary" href="{{ route('reports.index') }}">Lihat laporan</a>
                    <a class="button" href="{{ route('reports.print') }}">Cetak laporan</a>
                </div>
            </div>

            <div class="content">
                @yield('content')
            </div>

            <div class="footer">© 2026 Inventra Flow</div>
        </main>
    </div>
</body>
</html>
