@extends('layouts.sirama')
@section('title', 'Ambil Kelas')

@section('content')
<div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-5 py-2.5 border-b border-gray-100 font-bold text-gray-700">Daftar Kelas Tersedia</div>
    <table class="w-full text-xs">
        <thead class="bg-[#c61a37] text-white">
            <tr>
                <th class="px-4 py-2 text-left">MATA KULIAH</th>
                <th class="px-4 py-2 text-center">KELAS</th>
                <th class="px-4 py-2 text-center">SKS</th>
                <th class="px-4 py-2 text-center">JADWAL</th>
                <th class="px-4 py-2 text-center">KUOTA</th>
                <th class="px-4 py-2 text-center">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($kelasList as $k)
                <tr>
                    <td class="px-4 py-2.5">{{ $k->mataKuliah->kode }} - {{ $k->mataKuliah->nama }}</td>
                    <td class="px-4 py-2.5 text-center font-semibold">{{ $k->nama_kelas }}</td>
                    <td class="px-4 py-2.5 text-center">{{ $k->mataKuliah->sks }}</td>
                    <td class="px-4 py-2.5 text-center">{{ $k->hari }}, {{ $k->jam_mulai }}–{{ $k->jam_selesai }}</td>
                    <td class="px-4 py-2.5 text-center">{{ $k->terisi }} / {{ $k->kuota }}</td>
                    <td class="px-4 py-2.5 text-center">
                        @if(in_array($k->id, $sudahDiambil))
                            <span class="text-green-700 font-semibold">Diambil</span>
                        @else
                            <form method="POST" action="{{ route('registrasi.ambil') }}">
                                @csrf
                                <input type="hidden" name="kelas_id" value="{{ $k->id }}">
                                <button type="submit" class="px-3 py-1 bg-[#c61a37] text-white rounded hover:bg-red-800">Ambil</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection