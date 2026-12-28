@extends('layouts.sirama')
@section('title', 'Jadwal Kuliah')

@section('content')
<div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-100 font-bold text-center text-gray-700">JADWAL MATA KULIAH SEMESTER</div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs border-collapse">
            <thead class="bg-[#c61a37] text-white">
                <tr>
                    <th class="px-3 py-2 border border-red-700 w-24">SHIFT</th>
                    @foreach($hariList as $hari)
                        <th class="px-3 py-2 border border-red-700">{{ $hari }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    // Catat slot yang sudah tertutup rowspan dari jam sebelumnya
                    $skip = [];
                @endphp
                @foreach($shifts as $idx => $shift)
                    <tr>
                        <td class="px-3 py-2 bg-gray-100 font-semibold text-center border border-gray-200">{{ $shift }} WIB</td>
                        @foreach($hariList as $hari)
                            @if(!empty($skip[$hari][$idx]))
                                @continue
                            @endif

                            @php
                                $kelasDiSlot = $krsBerlaku->first(function($k) use ($hari, $shift) {
                                    return $k->kelas->hari === $hari && $k->kelas->jam_mulai === $shift;
                                });
                            @endphp

                            @if($kelasDiSlot)
                                @php
                                    $rowspan = max(1, (int) $kelasDiSlot->kelas->mataKuliah->sks);
                                    for ($s = 1; $s < $rowspan; $s++) {
                                        $skip[$hari][$idx + $s] = true;
                                    }
                                @endphp
                                <td rowspan="{{ $rowspan }}" class="px-2 py-2 border border-blue-200 text-center align-middle bg-blue-50 text-blue-900 font-semibold">
                                    <div>{{ $kelasDiSlot->kelas->mataKuliah->nama }} ({{ $kelasDiSlot->kelas->nama_kelas }})</div>
                                    <div class="text-[10px] font-normal text-blue-700 mt-1">
                                        {{ $kelasDiSlot->kelas->jam_mulai }}–{{ $kelasDiSlot->kelas->jam_selesai }} WIB ({{ $kelasDiSlot->kelas->mataKuliah->sks }} SKS)
                                    </div>
                                </td>
                            @else
                                <td class="px-2 py-2 border border-gray-200 text-center"></td>
                            @endif
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection