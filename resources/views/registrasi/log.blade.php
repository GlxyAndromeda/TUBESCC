@extends('layouts.sirama')
@section('title', 'Log Proses')

@section('content')
<div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-5 py-2.5 border-b border-gray-100 font-bold text-gray-700">Riwayat Pengambilan Mata Kuliah</div>
    <table class="w-full text-xs">
        <thead class="bg-[#c61a37] text-white">
            <tr>
                <th class="px-4 py-2 text-left">TANGGAL</th>
                <th class="px-4 py-2 text-left">PROSES</th>
                <th class="px-4 py-2 text-left">JENIS</th>
                <th class="px-4 py-2 text-left">MATA KULIAH</th>
                <th class="px-4 py-2 text-left">PENGGUNA</th>
                <th class="px-4 py-2 text-left">DESKRIPSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logMatkul as $l)
                <tr>
                    <td class="px-4 py-2">{{ $l->created_at }}</td>
                    <td class="px-4 py-2">{{ $l->proses }}</td>
                    <td class="px-4 py-2">{{ $l->jenis }}</td>
                    <td class="px-4 py-2">{{ $l->mata_kuliah }}</td>
                    <td class="px-4 py-2">{{ $l->pengguna }}</td>
                    <td class="px-4 py-2">{{ $l->deskripsi }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-10 text-center text-[#c61a37] font-bold">Data Tidak Ditemukan!</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-3">{{ $logMatkul->links() }}</div>
</div>
@endsection