<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Audit Log</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1a1a1a; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #DC2626; padding-bottom: 12px; }
        .header h1 { font-size: 18px; color: #DC2626; margin-bottom: 4px; }
        .header p { font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #DC2626; color: white; padding: 7px 5px; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 6px 5px; border-bottom: 1px solid #e5e5e5; font-size: 9px; word-wrap: break-word; }
        tr:nth-child(even) { background-color: #fafafa; }
        .footer { margin-top: 20px; text-align: right; font-size: 9px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Audit Log — Koperasi Desa Jajar</h1>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }} — Total: {{ $logs->count() }} entri</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 16%">Waktu</th>
                <th style="width: 14%">User</th>
                <th style="width: 12%">Aksi</th>
                <th style="width: 13%">Entitas</th>
                <th style="width: 40%">Detail</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $i => $log)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::createFromTimestampMs($log->createdAtEpochMs)->format('d/m/Y H:i:s') }}</td>
                <td>{{ $log->user->name ?? 'System' }}</td>
                <td>{{ $log->action }}</td>
                <td>{{ $log->entity }}</td>
                <td>{{ $log->detail ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        SIKMP — Sistem Informasi Koperasi Multi Platform
    </div>
</body>
</html>
