@extends('layouts.app')

@section('content')
<div style="margin-bottom: 24px;">
    <h2 style="font-size: 1.4rem; font-weight: 700; color: #0f172a; margin-bottom: 4px;">Kelola Survei</h2>
    <p style="font-size: 0.88rem; color: #64748b;">Tambah dan perbarui agenda survei dan sensus BPS Kota Sukabumi.</p>
</div>

<section style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px;">
    <h3 style="font-size: 1rem; margin-bottom: 16px; color: #0f172a;">Tambah Agenda Survei</h3>
    <form action="{{ route('survei.store') }}" method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
        @csrf
        <label style="font-size: .82rem; color: #475569;">Kode
            <input name="kode" value="{{ old('kode') }}" required maxlength="50" style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
        </label>
        <label style="font-size: .82rem; color: #475569;">Nama survei
            <input name="nama" value="{{ old('nama') }}" required maxlength="255" style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
        </label>
        <label style="font-size: .82rem; color: #475569;">Periode
            <input name="periode" value="{{ old('periode') }}" required maxlength="100" placeholder="Contoh: Januari 2027" style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
        </label>
        <label style="font-size: .82rem; color: #475569;">Status
            <select name="status" required style="display: block; width: 100%; margin-top: 6px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 7px;">
                <option value="direncanakan">Direncanakan</option>
                <option value="berjalan">Sedang berjalan</option>
                <option value="selesai">Selesai</option>
            </select>
        </label>
        <button type="submit" style="padding: 11px 16px; color: white; background: #1e293b; border: 0; border-radius: 7px; cursor: pointer;">Tambah survei</button>
    </form>
</section>

<section style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; overflow-x: auto;">
    <h3 style="font-size: 1rem; margin-bottom: 16px; color: #0f172a;">Daftar Agenda ({{ $surveis->count() }})</h3>
    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: #f8fafc; color: #475569; font-size: .75rem; text-transform: uppercase;">
                <th style="padding: 12px;">Kode</th>
                <th style="padding: 12px;">Nama survei</th>
                <th style="padding: 12px;">Periode</th>
                <th style="padding: 12px;">Status</th>
                <th style="padding: 12px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($surveis as $survei)
                <tr style="border-top: 1px solid #e2e8f0;">
                        <td style="padding: 10px;">
                            <form id="update-survei-{{ $survei->id }}" action="{{ route('survei.update', $survei->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                            </form>
                            <input form="update-survei-{{ $survei->id }}" name="kode" value="{{ $survei->kode }}" required maxlength="50" style="width: 110px; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px;">
                        </td>
                        <td style="padding: 10px;"><input form="update-survei-{{ $survei->id }}" name="nama" value="{{ $survei->nama }}" required maxlength="255" style="min-width: 190px; width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px;"></td>
                        <td style="padding: 10px;"><input form="update-survei-{{ $survei->id }}" name="periode" value="{{ $survei->periode }}" required maxlength="100" style="min-width: 130px; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px;"></td>
                        <td style="padding: 10px;">
                            <select form="update-survei-{{ $survei->id }}" name="status" style="padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px;">
                                <option value="direncanakan" @selected($survei->status === 'direncanakan')>Direncanakan</option>
                                <option value="berjalan" @selected($survei->status === 'berjalan')>Sedang berjalan</option>
                                <option value="selesai" @selected($survei->status === 'selesai')>Selesai</option>
                            </select>
                        </td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <button form="update-survei-{{ $survei->id }}" type="submit" style="padding: 8px 10px; color: white; background: #2563eb; border: 0; border-radius: 6px; cursor: pointer;">Simpan</button>
                            <form action="{{ route('survei.destroy', $survei->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Hapus agenda survei ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding: 8px 10px; color: #b91c1c; background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; cursor: pointer;">Hapus</button>
                            </form>
                        </td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding: 24px; text-align: center; color: #64748b;">Belum ada agenda survei. Tambahkan agenda melalui formulir di atas.</td></tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection
