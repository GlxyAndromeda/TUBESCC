<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Krs;
use App\Models\LogProses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrasiController extends Controller
{
    public function status()
    {
        $user = Auth::user();
        return view('registrasi.status', compact('user'));
    }

    public function arsip()
    {
        $user = Auth::user();
        $krsBerlaku = Krs::with('kelas.mataKuliah')
            ->where('user_id', $user->id)
            ->where('status', 'BERLAKU')
            ->get();

        $riwayatKrs = Krs::with('kelas.mataKuliah')
            ->where('user_id', $user->id)
            ->where('status', '!=', 'BERLAKU')
            ->get();

        return view('registrasi.arsip', compact('user', 'krsBerlaku', 'riwayatKrs'));
    }

    public function log()
    {
        $user = Auth::user();
        $logMatkul = LogProses::where('user_id', $user->id)
            ->where('kategori', 'MATA_KULIAH')
            ->latest()
            ->paginate(10, ['*'], 'matkul_page');

        $logRegistrasi = LogProses::where('user_id', $user->id)
            ->where('kategori', 'REGISTRASI')
            ->latest()
            ->paginate(10, ['*'], 'reg_page');

        return view('registrasi.log', compact('user', 'logMatkul', 'logRegistrasi'));
    }

    public function jadwal()
    {
        $user = Auth::user();
        $hariList = ['SENIN', 'SELASA', 'RABU', 'KAMIS', "JUM'AT", 'SABTU', 'MINGGU'];
        $shifts = [];
        for ($h = 6; $h <= 22; $h++) {
            $shifts[] = str_pad((string)$h, 2, '0', STR_PAD_LEFT) . ':30';
        }

        $krsBerlaku = Krs::with('kelas.mataKuliah')
            ->where('user_id', $user->id)
            ->where('status', 'BERLAKU')
            ->get();

        return view('registrasi.jadwal', compact('user', 'hariList', 'shifts', 'krsBerlaku'));
    }

    public function ambilForm()
    {
        $user = Auth::user();
        $kelasList = Kelas::with('mataKuliah')->orderBy('mata_kuliah_id')->orderBy('nama_kelas')->get();
        $sudahDiambil = Krs::where('user_id', $user->id)
            ->where('status', 'BERLAKU')
            ->pluck('kelas_id')
            ->toArray();

        return view('registrasi.ambil', compact('user', 'kelasList', 'sudahDiambil'));
    }

    public function ambil(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $user = Auth::user();
        $useLock = config('krs.use_lock', true);
        
        try {
            DB::transaction(function () use ($request, $user, $useLock) {
                $query = Kelas::with('mataKuliah')->where('id', $request->kelas_id);
                $kelas = $useLock ? $query->lockForUpdate()->first() : $query->first();

                // 1. Cek sudah diambil
                $exists = Krs::where('user_id', $user->id)
                    ->where('kelas_id', $kelas->id)
                    ->where('status', 'BERLAKU')
                    ->exists();
                if ($exists) {
                    throw new \RuntimeException('Kelas ini sudah kamu ambil.');
                }

                // 2. Cek batas SKS (maks 24)
                $totalSks = Krs::with('kelas.mataKuliah')
                    ->where('user_id', $user->id)
                    ->where('status', 'BERLAKU')
                    ->get()
                    ->sum(fn ($k) => $k->kelas->mataKuliah->sks);
                if ($totalSks + $kelas->mataKuliah->sks > 24) {
                    throw new \RuntimeException('Melebihi batas maksimum 24 SKS.');
                }

                // 3. Cek kuota
                if ($kelas->terisi >= $kelas->kuota) {
                    throw new \RuntimeException('Kuota kelas sudah penuh.');
                }

                // Jeda tipis saat tanpa lock agar race condition terlihat jelas di k6
                if (!$useLock) {
                    usleep(50000);
                }

                Krs::updateOrCreate(
                    ['user_id' => $user->id, 'kelas_id' => $kelas->id],
                    ['semester' => 'SEMESTER GENAP - 2627', 'status' => 'BERLAKU']
                );

                $kelas->increment('terisi');

                LogProses::create([
                    'user_id' => $user->id,
                    'kategori' => 'MATA_KULIAH',
                    'proses' => 'AMBIL KELAS',
                    'jenis' => 'TAMBAH',
                    'mata_kuliah' => $kelas->mataKuliah->nama . ' (' . $kelas->nama_kelas . ')',
                    'pengguna' => $user->nim ?? $user->email,
                    'deskripsi' => 'Berhasil mengambil kelas (lock=' . ($useLock ? 'ON' : 'OFF') . ')',
                ]);
            });

            return back()->with('success', 'Berhasil mengambil kelas!');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function batal($krsId)
    {
        $user = Auth::user();
        DB::transaction(function () use ($krsId, $user) {
            $krs = Krs::with('kelas.mataKuliah')
                ->where('id', $krsId)
                ->where('user_id', $user->id)
                ->where('status', 'BERLAKU')
                ->firstOrFail();

            $krs->update(['status' => 'BATAL']);
            $krs->kelas->decrement('terisi');

            LogProses::create([
                'user_id' => $user->id,
                'kategori' => 'MATA_KULIAH',
                'proses' => 'BATAL KELAS',
                'jenis' => 'HAPUS',
                'mata_kuliah' => $krs->kelas->mataKuliah->nama . ' (' . $krs->kelas->nama_kelas . ')',
                'pengguna' => $user->nim ?? $user->email,
                'deskripsi' => 'Kelas dibatalkan oleh mahasiswa',
            ]);
        });

        return back()->with('success', 'Kelas berhasil dibatalkan.');
    }
}