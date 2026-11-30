<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#1f2937}h1{font-size:18px;margin:0}p{margin:4px 0 14px;color:#64748b}.header{border-bottom:3px solid #16a34a;padding-bottom:10px;margin-bottom:16px}table{width:100%;border-collapse:collapse}th{background:#f0fdf4;color:#166534;text-align:left}th,td{border:1px solid #d1d5db;padding:7px}.footer{margin-top:14px;text-align:right;color:#64748b;font-size:9px}
</style></head><body>
<div class="header"><h1>Riwayat Kunjungan — Sistem Informasi UKS</h1><p>Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }}</p></div>
<table><thead><tr><th width="5%">No</th><th>Tanggal</th><th>Nama Siswa</th><th>Kelas/Jurusan</th><th>Keluhan</th><th>Obat</th><th>Jumlah</th></tr></thead><tbody>
@forelse($kunjungans as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->translatedFormat('d M Y') }}</td><td>{{ $item->siswa->nama }}</td><td>{{ $item->siswa->kelas }} / {{ $item->siswa->jurusan }}</td><td>{{ $item->keluhan }}</td><td>{{ $item->obat->nama_obat ?? '-' }}</td><td>{{ $item->jumlah_obat }}</td></tr>@empty<tr><td colspan="7" align="center">Tidak ada data kunjungan.</td></tr>@endforelse
</tbody></table><div class="footer">Sistem Informasi UKS</div>
</body></html>