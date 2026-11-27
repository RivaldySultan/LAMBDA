@extends('layouts.app')

@section('content')
<div style="margin-bottom: 24px;">
    <h2 style="font-size: 1.4rem; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Dashboard Pegawai</h2>
    <p style="font-size: .9rem; color: #64748b;">Ringkasan laporan perjalanan dinas Anda.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
        <div style="color: #64748b; font-size: .85rem;">Laporan bulan ini</div>
        <strong style="display: block; margin-top: 8px; font-size: 2rem; color: #0f172a;">{{ $jumlahLaporanBulanIni }}</strong>
    </div>
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
        <div style="color: #64748b; font-size: .85rem;">Menunggu verifikasi</div>
        <strong style="display: block; margin-top: 8px; font-size: 2rem; color: #2563eb;">{{ $laporanMenunggu }}</strong>
    </div>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 24px;">
    <a href="{{ route('pegawai.portal') }}" style="padding: 11px 16px; border-radius: 7px; background: #1e293b; color: white; text-decoration: none; font-weight: 600;">Buat / lihat laporan</a>
    <a href="{{ route('cetak.index') }}" style="padding: 11px 16px; border-radius: 7px; background: white; border: 1px solid #cbd5e1; color: #1e293b; text-decoration: none; font-weight: 600;">Cetak laporan</a>
    <a href="{{ route('info.index') }}" style="padding: 11px 16px; border-radius: 7px; background: white; border: 1px solid #cbd5e1; color: #1e293b; text-decoration: none; font-weight: 600;">Info BPS</a>
</div>

<section style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; overflow-x: auto;">
    <h3 style="font-size: 1rem; color: #0f172a; margin-bottom: 16px;">Laporan terbaru</h3>
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead><tr style="background: #f8fafc; color: #475569; font-size: .75rem; text-transform: uppercase;">
            <th style="padding: 12px;">Tanggal</th><th style="padding: 12px;">Kegiatan</th><th style="padding: 12px;">Status</th>
        </tr></thead>
        <tbody>
            @forelse($laporanTerbaru as $laporan)
                <tr style="border-top: 1px solid #e2e8f0;">
                    <td style="padding: 12px;">{{ $laporan->tanggal->format('d M Y') }}</td>
                    <td style="padding: 12px;">{{ $laporan->kegiatan_1 }}</td>
                    <td style="padding: 12px;">{{ ['submitted' => 'Menunggu verifikasi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'draft' => 'Draf'][$laporan->status] ?? $laporan->status }}</td>
                </tr>
            @empty
                <tr><td colspan="3" style="padding: 20px; text-align: center; color: #64748b;">Belum ada laporan. Mulai dengan membuat laporan perjalanan dinas.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
