@extends('layouts.sirama')
@section('title', 'Status')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-gray-500 text-white rounded p-5 text-center shadow">
        <div class="font-bold text-base">REGISTRASI I</div>
        <div class="text-xs opacity-90">DITIADAKAN</div>
    </div>
    <div class="bg-blue-500 text-white rounded p-5 text-center shadow">
        <div class="font-bold text-base">REGISTRASI II</div>
        <div class="text-xs opacity-90">AKTIF</div>
    </div>
    <div class="bg-gray-500 text-white rounded p-5 text-center shadow">
        <div class="font-bold text-base">PRS</div>
        <div class="text-xs opacity-90">TIDAK AKTIF</div>
    </div>
</div>

<div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-5 py-2.5 border-b border-gray-100 font-bold text-gray-700">Registrasi Tahap II</div>
    <table class="w-full text-xs">
        <thead class="bg-[#c61a37] text-white">
            <tr>
                <th class="px-5 py-2.5 text-left">PROSES</th>
                <th class="px-5 py-2.5 text-center w-48">STATUS</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <tr>
                <td class="px-5 py-3">SIAP REGISTRASI</td>
                <td class="px-5 py-3 text-center">
                    <span class="px-2 py-0.5 rounded font-semibold {{ $user->status_siap_registrasi === 'SUDAH' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $user->status_siap_registrasi }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="px-5 py-3">KRS DISETUJUI</td>
                <td class="px-5 py-3 text-center">
                    <span class="px-2 py-0.5 rounded font-semibold {{ $user->status_krs_disetujui === 'SUDAH' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $user->status_krs_disetujui }}
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection