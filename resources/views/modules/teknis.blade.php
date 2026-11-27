@extends('layouts.app')

@section('content')
<div style="margin-bottom: 24px;">
    <h2 style="font-size: 1.4rem; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Kelola Teknis</h2>
    <p style="font-size: 0.88rem; color: #64748b;">Master data bidang dan pembagian tugas teknis Badan Pusat Statistik Kota Sukabumi</p>
</div>

<div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <span style="font-size: 0.95rem; font-weight: 600; color: #1e293b;">Daftar Bidang & Fungsi Teknis ({{ $bidangs->count() }})</span>
    </div>

    <details style="margin-bottom: 20px;" @if($errors->any()) open @endif>
        <summary style="background-color: #1e293b; color: white; border: none; padding: 9px 18px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; width: fit-content; margin-left: auto; list-style: none;">
            <svg style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Bidang
        </summary>
        <form action="{{ route('teknis.store') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end; padding: 18px; margin-top: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
            @csrf
            <label style="font-size: .82rem; color: #475569;">Kode
                <input name="kode" value="{{ old('kode') }}" required maxlength="50" style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
            </label>
            <label style="font-size: .82rem; color: #475569;">Nama bidang
                <input name="nama" value="{{ old('nama') }}" required maxlength="255" style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
            </label>
            <label style="font-size: .82rem; color: #475569;">Koordinator
                <input name="koordinator" value="{{ old('koordinator') }}" maxlength="255" style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
            </label>
            <label style="font-size: .82rem; color: #475569;">Status
                <select name="status" required style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
                    <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </label>
            <button type="submit" style="padding: 11px 16px; color: white; background: #2563eb; border: 0; border-radius: 7px; cursor: pointer;">Simpan Bidang</button>
        </form>
    </details>

    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr>
                <th style="padding: 12px 16px; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; color: #475569; font-weight: 600; width: 60px;">No</th>
                <th style="padding: 12px 16px; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; color: #475569; font-weight: 600;">Kode</th>
                <th style="padding: 12px 16px; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; color: #475569; font-weight: 600;">Nama Fungsi / Tim Teknis</th>
                <th style="padding: 12px 16px; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; color: #475569; font-weight: 600;">Koordinator</th>
                <th style="padding: 12px 16px; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.75rem; text-transform: uppercase; color: #475569; font-weight: 600; text-align: right;">Status</th>
            </tr>
        </thead>
        <tbody style="font-size: 0.9rem; color: #334155;">
            @forelse($bidangs as $index => $bidang)
                <tr>
                    <td style="padding: 14px 16px; border-bottom: 1px solid #e2e8f0;">{{ $index + 1 }}</td>
                    <td style="padding: 14px 16px; border-bottom: 1px solid #e2e8f0; font-family: monospace; font-weight: 600;">{{ $bidang->kode }}</td>
                    <td style="padding: 14px 16px; border-bottom: 1px solid #e2e8f0; font-weight: 500;">{{ $bidang->nama }}</td>
                    <td style="padding: 14px 16px; border-bottom: 1px solid #e2e8f0;">{{ $bidang->koordinator ?: '-' }}</td>
                    <td style="padding: 14px 16px; border-bottom: 1px solid #e2e8f0; text-align: right; color: {{ $bidang->status === 'aktif' ? '#16a34a' : '#64748b' }}; font-weight: 600;">{{ $bidang->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 24px; text-align: center; color: #64748b;">Belum ada data bidang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
