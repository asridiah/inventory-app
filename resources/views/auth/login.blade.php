<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Inventory-App</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #05070d;
            color: #f7fbff;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(420px, .85fr);
            overflow: hidden;
        }

        .brand-panel {
            position: relative;
            padding: 58px 7vw;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(circle at 12% 20%, rgba(20, 184, 166, .24), transparent 27%),
                radial-gradient(circle at 82% 72%, rgba(244, 114, 182, .16), transparent 26%),
                linear-gradient(135deg, #08111f 0%, #09131b 44%, #02050a 100%);
            border-right: 1px solid rgba(148, 163, 184, .16);
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: linear-gradient(to bottom, rgba(0,0,0,.9), transparent 85%);
        }

        .brand-content,
        .preview-card {
            position: relative;
            z-index: 1;
        }

        .brand-mark {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 48px;
            font-weight: 800;
            font-size: 26px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: #051018;
            background: linear-gradient(135deg, #5eead4, #facc15);
            box-shadow: 0 18px 45px rgba(45, 212, 191, .25);
        }

        h1 {
            max-width: 820px;
            font-size: clamp(42px, 5.4vw, 76px);
            line-height: 1.02;
            font-weight: 850;
            letter-spacing: 0;
        }

        h1 span {
            color: #5eead4;
        }

        .lead {
            max-width: 680px;
            margin-top: 28px;
            color: #aab8ca;
            font-size: 21px;
            line-height: 1.65;
        }

        .preview-card {
            width: min(760px, 100%);
            margin-top: 56px;
            padding: 26px;
            border: 1px solid rgba(148, 163, 184, .18);
            border-radius: 8px;
            background: linear-gradient(145deg, rgba(15, 23, 42, .9), rgba(8, 13, 24, .78));
            box-shadow: 0 34px 90px rgba(0,0,0,.42);
        }

        .preview-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 28px;
            color: #cbd5e1;
            font-weight: 700;
        }

        .status-pill {
            padding: 7px 12px;
            border-radius: 999px;
            color: #052e2b;
            background: #99f6e4;
            font-size: 12px;
            font-weight: 800;
        }

        .metric-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .metric {
            min-height: 96px;
            padding: 16px;
            border: 1px solid rgba(148, 163, 184, .14);
            border-radius: 8px;
            background: rgba(2, 6, 23, .58);
        }

        .metric small {
            color: #94a3b8;
            font-weight: 600;
        }

        .metric strong {
            display: block;
            margin-top: 10px;
            color: #f8fafc;
            font-size: 26px;
        }

        .chart {
            height: 148px;
            display: flex;
            align-items: end;
            gap: 12px;
            padding: 18px;
            border-radius: 8px;
            background:
                linear-gradient(180deg, rgba(45, 212, 191, .09), rgba(244, 114, 182, .06)),
                rgba(2, 6, 23, .6);
            border: 1px solid rgba(148, 163, 184, .13);
        }

        .bar {
            flex: 1;
            min-width: 16px;
            border-radius: 8px 8px 3px 3px;
            background: linear-gradient(180deg, #5eead4, #0f766e);
            box-shadow: 0 0 26px rgba(45, 212, 191, .28);
        }

        .bar:nth-child(even) {
            background: linear-gradient(180deg, #facc15, #a16207);
        }

        .form-panel {
            display: grid;
            place-items: center;
            padding: 52px 6vw;
            background:
                radial-gradient(circle at 90% 8%, rgba(94, 234, 212, .12), transparent 23%),
                #030408;
        }

        .login-card {
            width: min(100%, 520px);
        }

        .login-card h2 {
            font-size: 50px;
            line-height: 1;
            margin-bottom: 16px;
            font-weight: 850;
        }

        .login-card p {
            color: #8392a8;
            font-size: 18px;
            line-height: 1.55;
            margin-bottom: 42px;
        }

        .field {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #c9d4e5;
            font-weight: 700;
        }

        input {
            width: 100%;
            height: 64px;
            padding: 0 18px;
            border: 1px solid #1f2a3c;
            border-radius: 8px;
            outline: none;
            background: #0b0f19;
            color: #f8fafc;
            font-size: 18px;
            transition: .2s ease;
        }

        input:focus {
            border-color: #5eead4;
            box-shadow: 0 0 0 4px rgba(94, 234, 212, .1);
        }

        button {
            width: 100%;
            height: 66px;
            margin-top: 22px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            color: #041015;
            background: linear-gradient(135deg, #5eead4, #facc15);
            font-size: 18px;
            font-weight: 850;
            transition: .2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(94, 234, 212, .18);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 28px 0;
            color: #66758b;
            font-size: 14px;
            font-weight: 700;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #1f2a3c;
        }

        .google-button {
            width: 100%;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: 1px solid #1f2a3c;
            border-radius: 8px;
            cursor: pointer;
            color: #f8fafc;
            background: #0b0f19;
            font-size: 17px;
            font-weight: 800;
            transition: .2s ease;
        }

        .google-button:hover {
            border-color: #5eead4;
            transform: translateY(-2px);
            box-shadow: 0 14px 34px rgba(94, 234, 212, .12);
        }

        .google-mark {
            width: 24px;
            height: 24px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #111827;
            background: #ffffff;
            font-size: 15px;
            font-weight: 900;
        }

        .help-text {
            margin-top: 26px;
            color: #66758b;
            font-size: 14px;
            text-align: center;
        }

        @media (max-width: 980px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                min-height: auto;
                padding: 38px 24px;
            }

            .form-panel {
                padding: 42px 24px 58px;
            }

            .preview-card {
                margin-top: 36px;
            }
        }

        @media (max-width: 620px) {
            .metric-row {
                grid-template-columns: 1fr;
            }

            .login-card h2 {
                font-size: 40px;
            }

            input,
            button {
                height: 58px;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="brand-panel">
            <div class="brand-content">
                <div class="brand-mark">
                    <div class="brand-icon">I</div>
                    <span>Inventra Flow</span>
                </div>

                <h1>Kontrol stok, laporan, dan pesan bisnis dalam satu <span>ruang kerja.</span></h1>
                <p class="lead">
                    Pantau barang masuk, stok menipis, nilai inventaris, dan komunikasi operasional sebelum masuk ke dashboard utama.
                </p>
            </div>

            <div class="preview-card" aria-hidden="true">
                <div class="preview-top">
                    <span>Inventory Command Board</span>
                    <span class="status-pill">LIVE STOCK</span>
                </div>

                <div class="metric-row">
                    <div class="metric">
                        <small>Total Produk</small>
                        <strong>128</strong>
                    </div>
                    <div class="metric">
                        <small>Stok Aman</small>
                        <strong>92%</strong>
                    </div>
                    <div class="metric">
                        <small>Low Stock</small>
                        <strong>14</strong>
                    </div>
                </div>

                <div class="chart">
                    <span class="bar" style="height: 48%"></span>
                    <span class="bar" style="height: 72%"></span>
                    <span class="bar" style="height: 58%"></span>
                    <span class="bar" style="height: 90%"></span>
                    <span class="bar" style="height: 66%"></span>
                    <span class="bar" style="height: 82%"></span>
                    <span class="bar" style="height: 54%"></span>
                </div>
            </div>
        </section>

        <section class="form-panel">
            <div class="login-card">
                <h2>Masuk</h2>
                <p>Selamat datang kembali. Masukkan akun internal untuk membuka Inventory-App.</p>

                @if(session('oauth_error'))
                    <div style="margin-bottom:22px;padding:14px 16px;border:1px solid rgba(248,113,113,.34);border-radius:8px;color:#fecaca;background:rgba(127,29,29,.34);font-weight:700;">
                        {{ session('oauth_error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" placeholder="admin@inventory.test" required autofocus>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="Password akun" required>
                    </div>

                    <button type="submit">Masuk ke Inventory</button>
                </form>

                <div class="divider">atau</div>

                <a class="google-button" href="{{ route('auth.google.redirect') }}">
                    <span class="google-mark">G</span>
                    <span>Masuk dengan Google</span>
                </a>

                <div class="help-text">Gunakan akun internal yang biasa dipakai untuk mengelola data inventaris.</div>
            </div>
        </section>
    </main>
</body>
</html>
