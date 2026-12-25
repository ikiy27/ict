<!DOCTYPE html>
<html lang="ms">

<head>
    <title>Log Masuk - e-Kehadiran JPICT KDN</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Sistem Pengurusan Kehadiran Mesyuarat JPICT Kementerian Dalam Negeri">

    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/animation/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0b2447;
            --navy-2: #123763;
            --navy-3: #1c4a8c;
            --gold: #c8a44d;
            --gold-dark: #a8862f;
            --gold-soft: #f7f0dd;
            --border: #e3e9f2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-3) 55%, var(--navy-2) 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 24px;
        }

        .login-shell {
            width: 100%; max-width: 960px; background: #fff; border-radius: 1rem;
            overflow: hidden; box-shadow: 0 24px 60px rgba(7,23,51,.45);
            display: flex; min-height: 540px;
        }

        .login-side {
            flex: 1 1 45%; background: linear-gradient(160deg, var(--navy) 0%, var(--navy-2) 100%);
            color: #fff; padding: 40px 34px; display: flex; flex-direction: column; justify-content: space-between;
            position: relative;
        }
        .login-side::after {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 85% 15%, rgba(200,164,77,.25), transparent 45%);
            pointer-events: none;
        }
        .crest-row { display: flex; gap: 14px; align-items: center; }
        .crest-row img { height: 56px; width: auto; }
        .side-title { font-size: 1.15rem; font-weight: 700; line-height: 1.45; }
        .side-sub { color: #c6d2e4; font-size: .8rem; margin-top: 6px; }
        .side-points { list-style: none; margin: 28px 0 0; padding: 0; position: relative; z-index: 1; }
        .side-points li { color: #dbe4f2; font-size: .8rem; padding: 8px 0 8px 26px; position: relative; }
        .side-points li::before {
            content: '\F26E'; font-family: 'bootstrap-icons', 'Bootstrap Icons';
            color: var(--gold); position: absolute; left: 0; font-size: .9rem;
        }
        .side-footer { color: #9fb0cb; font-size: .7rem; }

        .login-main { flex: 1 1 55%; padding: 44px 46px; display: flex; flex-direction: column; justify-content: center; }
        .login-title { color: var(--navy); font-size: 1.3rem; font-weight: 700; }
        .login-title span { color: var(--gold-dark); }
        .login-desc { color: #5f6b7d; font-size: .8rem; margin: 6px 0 26px; }

        .form-label { font-weight: 500; font-size: .78rem; color: #5f6b7d; margin-bottom: .375rem; display: block; }
        .form-control {
            width: 100%; border: 1px solid var(--border); border-radius: .5rem;
            padding: .65rem .875rem; font-size: .8125rem; transition: border-color .15s ease, box-shadow .15s ease;
        }
        .form-control:focus { outline: none; border-color: var(--navy-3); box-shadow: 0 0 0 3px rgba(28,74,140,.12); }
        select.form-control { background: #fff; }

        .input-icon { position: relative; margin-bottom: 16px; }
        .input-icon i { position: absolute; left: 12px; top: 12px; color: #93a1b8; }
        .input-icon .form-control { padding-left: 36px; }

        .btn-masuk {
            width: 100%; background: var(--navy); color: #fff; border: none; border-radius: .5rem;
            padding: .7rem 1rem; font-size: .85rem; font-weight: 600; transition: all .2s ease;
        }
        .btn-masuk:hover { background: var(--navy-3); transform: translateY(-1px); }

        .hint {
            margin-top: 18px; background: var(--gold-soft); border: 1px solid #eadfc0;
            border-radius: .5rem; padding: 10px 12px; color: #7c5a10; font-size: .72rem;
        }

        .alert-demo {
            margin-top: 14px; background: #e9f7ef; border-left: 4px solid #1f8a5a;
            border-radius: .5rem; padding: 10px 12px; color: #14532d; font-size: .75rem;
        }

        @media (max-width: 820px) {
            .login-shell { flex-direction: column; }
            .login-side { padding: 28px 24px; }
            .login-main { padding: 28px 24px; }
        }
    </style>
</head>

<body>
    <div class="login-shell">
        <div class="login-side">
            <div>
                <div class="crest-row">
                    <img src="{{ asset('assets/images/jata-negara.svg') }}" alt="Jata Negara Malaysia">
                    <img src="{{ asset('assets/images/kdn-logo.svg') }}" alt="Identiti Kementerian Dalam Negeri">
                </div>
                <h1 class="side-title" style="margin-top: 26px;">e-Kehadiran JPICT<br>Kementerian Dalam Negeri</h1>
                <p class="side-sub">Sistem pengurusan, pemantauan dan pelaporan kehadiran Mesyuarat Jawatankuasa Pemandu ICT (JPICT)</p>
                <ul class="side-points">
                    <li>Pendaftaran kehadiran fizikal, dalam talian dan wakil</li>
                    <li>Sejarah kehadiran individu dengan peratusan</li>
                    <li>Dashboard statistik masa nyata Urus Setia</li>
                    <li>Laporan rasmi dalam format PDF dan Excel</li>
                </ul>
            </div>
            <div class="side-footer">&copy; {{ date('Y') }} Bahagian Pengurusan Maklumat, Kementerian Dalam Negeri</div>
        </div>

        <div class="login-main">
            <div>
                <div class="login-title">e-<span>JPICT</span> KDN</div>
                <p class="login-desc">Sila log masuk menggunakan e-mel rasmi dan kata laluan anda.</p>

                @if (session('success'))
                    <div class="alert-demo">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-demo" style="background:#fdecec; border-color:#c0392b; color:#7f1d1d;">
                        <ul style="margin:0; padding-left:16px;">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label" for="peranan">Peranan Pengguna</label>
                        <div class="input-icon">
                            <i class="bi bi-person-badge"></i>
                            <select id="peranan" name="peranan" class="form-control">
                                @foreach ($peranan as $kod => $label)
                                    <option value="{{ $kod }}" {{ $kod === 'urussetia' ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <label class="form-label" for="emel">E-mel Rasmi</label>
                    <div class="input-icon">
                        <i class="bi bi-envelope"></i>
                        <input id="emel" type="email" class="form-control" name="emel" value="{{ old('emel') }}" placeholder="nama@moha.gov.my" required autofocus>
                    </div>

                    <label class="form-label" for="katalaluan">Kata Laluan</label>
                    <div class="input-icon">
                        <i class="bi bi-lock"></i>
                        <input id="katalaluan" type="password" class="form-control" name="katalaluan" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-masuk mt-2"><i class="bi bi-box-arrow-in-right mr-2"></i>Log Masuk</button>
                </form>

                <div class="hint">
                    <strong>Nota:</strong> Mod antara muka demonstrasi. Pilih peranan untuk melihat capaian modul yang berbeza: Super Admin, Urus Setia JPICT, Ahli Mesyuarat dan Pengurusan.
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/vendor-all.min.js') }}"></script>
</body>

</html>
