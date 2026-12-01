@php
    [$title, $message, $icon] = match ($status) {
        401 => ['Perlu masuk terlebih dahulu', 'Silakan masuk ke akunmu untuk membuka halaman ini.', 'error-lock'],
        403 => ['Akses belum tersedia', 'Kamu belum memiliki izin untuk membuka halaman ini.', 'error-shield'],
        404 => ['Halaman tidak ditemukan', 'Tautan ini mungkin sudah berubah atau halaman yang kamu cari tidak tersedia.', 'error-not-found'],
        419 => ['Sesi telah berakhir', 'Sesi kamu sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.', 'error-session'],
        429 => ['Terlalu banyak permintaan', 'Kamu melakukan terlalu banyak permintaan dalam waktu singkat. Coba lagi sebentar lagi.', 'error-rate-limit'],
        default => ['Permintaan tidak dapat diproses', 'Periksa kembali alamat atau data yang kamu kirim, lalu coba lagi.', 'error-request'],
    };
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f9ff">
    <title>{{ $status }} · {{ $title }} | CollabSpace</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; color: #172033; background: radial-gradient(ellipse at 50% 0%, #ecebff 0, #f8f9ff 48%, #f4f8ff 100%); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        main { width: min(100%, 560px); text-align: center; }
        .brand { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 42px; color: #202b45; font-size: 15px; font-weight: 750; letter-spacing: -.02em; text-decoration: none; }
        .brand img { display: block; width: 180px; max-width: 55vw; height: auto; }
        .card { padding: clamp(28px, 7vw, 52px); border: 1px solid #e8eaf4; border-radius: 26px; background: #ffffffd9; box-shadow: 0 24px 70px #25335b12; }
        .illustration { display: grid; width: 90px; height: 90px; place-items: center; margin: 0 auto 22px; border: 1px solid #e5e3ff; border-radius: 28px; color: #7066eb; background: linear-gradient(145deg, #f0efff, #eff7ff); }
        .illustration svg { width: 42px; height: 42px; }
        .code { margin: 0 0 8px; color: #7066eb; font-size: 13px; font-weight: 800; letter-spacing: .14em; }
        h1 { margin: 0; font-size: clamp(25px, 5vw, 34px); letter-spacing: -.04em; }
        .message { max-width: 390px; margin: 13px auto 0; color: #69738a; font-size: 15px; line-height: 1.7; }
        .actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 11px; margin-top: 29px; }
        .button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; padding: 0 19px; border: 1px solid #e1e5ee; border-radius: 13px; color: #39445d; background: #fff; font-size: 14px; font-weight: 700; text-decoration: none; transition: transform .15s, box-shadow .15s; }
        .button:hover { transform: translateY(-1px); box-shadow: 0 7px 18px #26345512; }
        .button-primary { gap: 8px; border-color: transparent; color: white; background: linear-gradient(110deg, #7165ed, #4b8fe9); box-shadow: 0 7px 18px #6c63ff35; }
        .button svg { width: 17px; height: 17px; }
        footer { margin-top: 22px; color: #9aa2b3; font-size: 12px; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition: none !important; } }
    </style>
</head>
<body>
    <main>
        <a class="brand" href="{{ route('home') }}" aria-label="CollabSpace, kembali ke beranda">
            <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace">
        </a>
        <section class="card" aria-labelledby="error-title">
            <div class="illustration"><x-ui-icon :name="$icon" class="h-11 w-11" /></div>
            <p class="code">ERROR {{ $status }}</p>
            <h1 id="error-title">{{ $title }}</h1>
            <p class="message">{{ $message }}</p>
            <div class="actions">
                <a class="button button-primary" href="{{ route('home') }}"><x-ui-icon name="error-home" />Kembali ke beranda</a>
                <a class="button" href="javascript:history.back()"><x-ui-icon name="error-retry" />Halaman sebelumnya</a>
            </div>
        </section>
        <footer>Butuh bantuan? Coba kembali beberapa saat lagi.</footer>
    </main>
</body>
</html>
