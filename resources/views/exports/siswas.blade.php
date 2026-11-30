<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#1f2937}h1{font-size:18px;margin:0}p{margin:4px 0 14px;color:#64748b}.header{border-bottom:3px solid #16a34a;padding-bottom:10px;margin-bottom:16px}table{width:100%;border-collapse:collapse}th{background:#f0fdf4;color:#166534;text-align:left}th,td{border:1px solid #d1d5db;padding:8px}.footer{margin-top:14px;text-align:right;color:#64748b;font-size:9px}
</style></head><body>
<div class="header"><h1>Data Siswa — Sistem Informasi UKS</h1><p>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }}</p></div>
<table><thead><tr><th width="5%">No</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Jenis Kelamin</th><th>No. HP</th></tr></thead><tbody>
@forelse($siswas as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item->nama }}</td><td>{{ $item->kelas }}</td><td>{{ $item->jurusan }}</td><td>{{ $item->jenis_kelamin === 'L' || $item->jenis_kelamin === 'Laki-laki' ? 'Laki-laki' : 'Perempuan' }}</td><td>{{ $item->no_hp }}</td></tr>@empty<tr><td colspan="6" align="center">Tidak ada data siswa.</td></tr>@endforelse
</tbody></table><div class="footer">Sistem Informasi UKS</div>
</body></html>