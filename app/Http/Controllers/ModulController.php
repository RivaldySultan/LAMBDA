<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Bidang;
use App\Models\Survei;
use App\Models\User;
use Illuminate\Http\Request;

class ModulController extends Controller
{
    public function teknis()
    {
        $bidangs = Bidang::orderBy('kode')->get();

        return view('modules.teknis', compact('bidangs'));
    }

    public function storeBidang(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:bidangs,kode',
            'nama' => 'required|string|max:255',
            'koordinator' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Bidang::create($validated);

        return redirect()->route('teknis.index')->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function survei()
    {
        $surveis = Survei::orderBy('created_at', 'desc')->get();

        return view('modules.survei', compact('surveis'));
    }

    public function storeSurvei(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:surveis,kode',
            'nama' => 'required|string|max:255',
            'periode' => 'required|string|max:100',
            'status' => 'required|in:direncanakan,berjalan,selesai',
        ]);

        Survei::create($validated);

        return redirect()->route('survei.index')->with('success', 'Agenda survei berhasil ditambahkan.');
    }

    public function updateSurvei(Request $request, int $id)
    {
        $survei = Survei::findOrFail($id);
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:surveis,kode,' . $survei->id,
            'nama' => 'required|string|max:255',
            'periode' => 'required|string|max:100',
            'status' => 'required|in:direncanakan,berjalan,selesai',
        ]);

        $survei->update($validated);

        return redirect()->route('survei.index')->with('success', 'Agenda survei berhasil diperbarui.');
    }

    public function destroySurvei(int $id)
    {
        Survei::findOrFail($id)->delete();

        return redirect()->route('survei.index')->with('success', 'Agenda survei berhasil dihapus.');
    }

    public function laporan(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('pegawai.portal');
        }

        $pegawai = User::where('role', 'pegawai')->get();
        $userId = $request->query('user_id');
        $tanggal = $request->query('tanggal');

        $laporans = Laporan::with('user')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($tanggal, fn($q) => $q->whereDate('tanggal', $tanggal))
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('modules.laporan', compact('pegawai', 'laporans', 'userId', 'tanggal'));
    }

    public function cetak(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('pegawai.cetak');
        }

        $pegawai = User::where('role', 'pegawai')->get();
        $userId = $request->query('user_id', $pegawai->first()?->id);
        $bulan = $request->query('bulan', date('Y-m'));
        $sertakanFoto = $request->has('sertakan_foto') ? $request->boolean('sertakan_foto') : true;

        $selectedUser = User::find($userId) ?? $pegawai->first();
        
        $laporans = Laporan::where('user_id', $selectedUser?->id)
            ->where('tanggal', 'like', "{$bulan}%")
            ->orderBy('tanggal', 'asc')
            ->get();

        // Pejabat Penilai / Kepala BPS
        $pejabatList = User::where('jabatan', 'Kepala Kantor')
            ->orWhere('jabatan', 'Kepala Sub Bagian Umum')
            ->get();
        
        if ($pejabatList->isEmpty()) {
            $pejabatList = User::all();
        }

        $pejabatId = $request->query('pejabat_id', $pejabatList->first()?->id);
        $selectedPejabat = User::find($pejabatId) ?? $pejabatList->first();

        // Nama Bulan Bahasa Indonesia
        $bulanAngka = (int) substr($bulan, 5, 2);
        $tahun = substr($bulan, 0, 4);
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $periodeFormat = ($namaBulan[$bulanAngka] ?? 'Bulan') . ' ' . $tahun;

        return view('modules.cetak', compact(
            'pegawai',
            'selectedUser',
            'laporans',
            'userId',
            'bulan',
            'sertakanFoto',
            'pejabatList',
            'selectedPejabat',
            'periodeFormat'
        ));
    }

    public function info()
    {
        return view('modules.info');
    }
}
