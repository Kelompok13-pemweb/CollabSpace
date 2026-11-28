<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Ringkasan CollabSpace</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 12px
        }

        h1 {
            color: #6C63FF;
        }

        .muted {
            color: #64748b;
            padding-top: 24px
        }
    </style>
</head>

<body>
    <h1>CollabSpace</h1>
    <h2>Ringkasan dashboard</h2>
    <p>Pengguna: {{ $user->name }} ({{ $user->getRoleNames()->implode(', ') }})</p>
    <p>Status akun: {{ $user->account_status }}</p>
    <p class="muted">Dibuat {{ $createdAt->format('d M Y H:i') }}</p>
</body>

</html>
