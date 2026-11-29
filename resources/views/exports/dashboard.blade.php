<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Ringkasan CollabSpace</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        h1 { color: #6C63FF; margin-bottom: 4px; }
        .muted { color: #64748b; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dbe3ef; padding: 8px 10px; text-align: left; }
        th { background: #f5f6ff; color: #334155; }
        td:first-child { width: 58%; }
    </style>
</head>
<body>
    <h1>CollabSpace</h1>
    <p class="muted">Ringkasan workspace · {{ $user->name }} · {{ $createdAt->format('d M Y H:i') }}</p>
    <table>
        <thead><tr><th>Data</th><th>Nilai</th></tr></thead>
        <tbody>
            @foreach($rows as [$label, $value])
                <tr><td>{{ $label }}</td><td>{{ $value }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
