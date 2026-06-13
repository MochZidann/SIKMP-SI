<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Anggota Koperasi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1a1a1a; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #DC2626; padding-bottom: 12px; }
        .header h1 { font-size: 18px; color: #DC2626; margin-bottom: 4px; }
        .header p { font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #DC2626; color: white; padding: 8px 6px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 7px 6px; border-bottom: 1px solid #e5e5e5; font-size: 10px; }
        tr:nth-child(even) { background-color: #fafafa; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-active { background-color: #dcfce7; color: #166534; }
        .badge-inactive { background-color: #fee2e2; color: #991b1b; }
        .footer { margin-top: 20px; text-align: right; font-size: 9px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Data Anggota Koperasi Desa Jajar</h1>
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }} — Total: {{ $members->count() }} anggota</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 15%">No. Anggota</th>
                <th style="width: 22%">Nama</th>
                <th style="width: 15%">Telepon</th>
                <th style="width: 30%">Alamat</th>
                <th style="width: 13%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $i => $member)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $member->memberNo }}</td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->phone ?? '-' }}</td>
                <td>{{ $member->address ?? '-' }}</td>
                <td>
                    <span class="badge {{ $member->isActive ? 'badge-active' : 'badge-inactive' }}">
                        {{ $member->isActive ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        SIKMP — Sistem Informasi Koperasi Multi Platform
    </div>
</body>
</html>
