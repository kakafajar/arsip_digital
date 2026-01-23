@extends('layouts.master')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h3 class="text-gray-700 text-3xl font-medium">Arsip Surat</h3>
    
    <div class="mt-4 flex border-b border-gray-200">
        <a href="{{ route('arsip.index', ['kategori' => 'masuk']) }}" class="mr-4 py-2 px-4 {{ $kategori == 'masuk' ? 'border-b-2 border-bulog-600 font-bold text-bulog-600' : 'text-gray-500 hover:text-gray-700' }}">
            Surat Masuk
        </a>
        <a href="{{ route('arsip.index', ['kategori' => 'keluar']) }}" class="py-2 px-4 {{ $kategori == 'keluar' ? 'border-b-2 border-bulog-600 font-bold text-bulog-600' : 'text-gray-500 hover:text-gray-700' }}">
            Surat Keluar
        </a>
    </div>

    <div class="mt-4 text-gray-600 text-sm">
        List {{ $kategori == 'masuk' ? 'surat masuk yang sudah dicetak lembar disposisinya' : 'surat keluar yang sudah diarsipkan' }}.
    </div>

    <div class="flex flex-col mt-8">
        <div class="-my-2 py-2 overflow-x-auto sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
            <div class="align-middle inline-block min-w-full shadow overflow-hidden sm:rounded-lg border-b border-gray-200">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">No Surat</th>
                            @if($kategori == 'masuk')
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Asal / Pengirim</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Tgl Terima</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            @else
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Tujuan</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Perihal</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Tanggal Surat</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @foreach($arsip as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                <div class="text-sm leading-5 text-gray-900">{{ $item->nomor_surat }}</div>
                                @if($kategori == 'masuk')
                                    <div class="text-xs leading-5 text-gray-500">{{ ucfirst($item->jenis ?? '') }} | {{ ucfirst($item->sifat ?? '') }}</div>
                                @endif
                            </td>
                            
                            @if($kategori == 'masuk')
                                <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                    <div class="text-sm leading-5 text-gray-900">{{ $item->asal_surat }}</div>
                                    <div class="text-xs leading-5 text-gray-500">{{ $item->pengirim }}</div>
                                </td>
                                <td class="px-6 py-4 border-b border-gray-200">
                                    <div class="text-sm leading-5 text-gray-900">{{ $item->perihal }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ $item->tanggal_terima }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200 text-sm leading-5 font-medium">
                                    <a href="{{ route('surat-masuk.print-disposisi', $item->id) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 mr-2">Cetak Ulang</a>
                                </td>
                            @else
                                <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                    <div class="text-sm leading-5 text-gray-900">{{ $item->tujuan_surat }}</div>
                                    <div class="text-xs leading-5 text-gray-500">{{ $item->penerima }}</div>
                                </td>
                                <td class="px-6 py-4 border-b border-gray-200">
                                    <div class="text-sm leading-5 text-gray-900">{{ $item->perihal }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $item->tanggal_surat }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
