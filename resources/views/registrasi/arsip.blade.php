@extends('layouts.sirama')
@section('title', 'Arsip KRS')

@section('content')
<div class="bg-white rounded shadow-sm border border-gray-200 p-5 space-y-5">
    <div class="text-center font-bold text-gray-700">ARSIP KARTU RENCANA STUDI (KRS) SEMESTER GENAP - 2627</div>

    <div>
        <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded text-xs font-bold mb-2">KRS BERLAKU</span>
        <table class="w-full text-xs border border-gray-200">
            <thead class="bg-green-200 text-green-900">
                <tr>
                    <th class="px-4 py-2 text-left">NAMA MATA KULIAH</th>
                    <th class="px-4 py-2 text-center">KELAS</th>
                    <th class="px-4 py-2 text-center">SKS</th>
                    <th class="px-4 py-2 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($krsBerlaku as $item)
                    <tr>
                        <td class="px-4 py-2.5">{{ $item->kelas->mataKuliah->nama }}</td>
                        <td class="px-4 py-2.5 text-center">{{ $item->kelas->nama_kelas }}</td>
                        <td class="px-4 py-2.5 text-center">{{ $item->kelas->mataKuliah->sks }}</td>
                        <td class="px-4 py-2.5 text-center">
                            <form method="POST" action="{{ route('registrasi.batal', $item->id) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Batal</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-10 text-center text-[#c61a37] font-bold">Data Tidak Ditemukan!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection