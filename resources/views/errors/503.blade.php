<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f9ff">
    <title>503 · Sedang pemeliharaan | CollabSpace</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; color: #172033; background: radial-gradient(ellipse at 50% 0%, #ecebff 0, #f8f9ff 48%, #f4f8ff 100%); font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        main { width: min(100%, 570px); text-align: center; }
        .brand { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 42px; color: #202b45; font-size: 15px; font-weight: 750; letter-spacing: -.02em; text-decoration: none; }
        .brand img { display: block; width: 180px; max-width: 55vw; height: auto; }
        .card { padding: clamp(28px, 7vw, 54px); border: 1px solid #e8eaf4; border-radius: 26px; background: #ffffffd9; box-shadow: 0 24px 70px #25335b12; }
        .illustration { position: relative; display: grid; width: 98px; height: 98px; place-items: center; margin: 0 auto 23px; border: 1px solid #e5e3ff; border-radius: 30px; color: #7066eb; background: linear-gradient(145deg, #f0efff, #eff7ff); }
        .illustration svg { width: 46px; height: 46px; }
        .status { display: inline-flex; align-items: center; gap: 7px; margin-bottom: 13px; padding: 7px 11px; border: 1px solid #f1dfb7; border-radius: 999px; color: #986316; background: #fff8e8; font-size: 11px; font-weight: 800; letter-spacing: .09em; }
        .dot { width: 7px; height: 7px; border-radius: 50%; background: #e3a633; box-shadow: 0 0 0 3px #e3a63322; }
        h1 { margin: 0; font-size: clamp(26px, 5vw, 35px); letter-spacing: -.04em; }
        .message { max-width: 410px; margin: 13px auto 0; color: #69738a; font-size: 15px; line-height: 1.75; }
        .hint { display: flex; align-items: flex-start; gap: 10px; margin-top: 27px; padding: 14px 16px; border: 1px solid #e9ebf4; border-radius: 14px; color: #737d92; background: #fafbff; text-align: left; font-size: 12px; line-height: 1.6; }
        .hint span { color: #7066eb; font-size: 16px; }
        .button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; margin-top: 24px; padding: 0 20px; border: 1px solid #e1e5ee; border-radius: 13px; color: #39445d; background: #fff; font-size: 14px; font-weight: 700; text-decoration: none; transition: transform .15s, box-shadow .15s; }
        .button:hover { transform: translateY(-1px); box-shadow: 0 7px 18px #26345512; }
        .button svg { width: 17px; height: 17px; margin-right: 8px; }
        footer { margin-top: 22px; color: #9aa2b3; font-size: 12px; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition: none !important; } }
    </style>
</head>
<body>
    <main>
        <a class="brand" href="{{ route('home') }}" aria-label="CollabSpace">
            <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace">
        </a>
        <section class="card" aria-labelledby="maintenance-title">
            <div class="illustration"><x-ui-icon name="error-maintenance" class="h-12 w-12" /></div>
            <div class="status"><span class="dot" aria-hidden="true"></span> PEMELIHARAAN BERLANGSUNG</div>
            <h1 id="maintenance-title">Kami segera kembali</h1>
            <p class="message">CollabSpace sedang menjalani pemeliharaan agar layanan tetap nyaman digunakan. Untuk sementara, halaman ini belum bisa dibuka.</p>
            <div class="hint"><span aria-hidden="true">ⓘ</span><span>Coba muat ulang halaman ini beberapa saat lagi. Data yang sudah tersimpan tetap aman.</span></div>
            <a class="button" href="{{ url()->current() }}"><x-ui-icon name="error-retry" />Muat ulang halaman</a>
        </section>
        <footer>Terima kasih sudah menunggu. Tim CollabSpace</footer>
    </main>
</body>
</html>
