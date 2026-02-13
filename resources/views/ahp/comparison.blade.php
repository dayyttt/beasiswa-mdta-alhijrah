@extends('layouts.app')

@section('title', 'Perbandingan Berpasangan AHP')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
        <div class="w-12 h-12 gradient-primary rounded-xl flex items-center justify-center shadow-lg">
            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        Perbandingan Berpasangan Kriteria (AHP)
    </h1>
    <p class="text-gray-500 mt-2">Bandingkan tingkat kepentingan antar kriteria untuk menentukan bobot</p>
</div>

@if(session('weights'))
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-l-4 border-blue-500 p-6 rounded-r-xl mb-6 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-bold text-lg text-blue-900 mb-3">✅ Hasil Perhitungan Bobot</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-1">Consistency Ratio</p>
                        <p class="text-2xl font-bold text-blue-600">{{ number_format(session('weights')['consistency_ratio'], 4) }}</p>
                    </div>
                    <div class="bg-white rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-1">Status Konsistensi</p>
                        @if(session('weights')['is_consistent'])
                            <p class="text-lg font-bold text-green-600">✓ KONSISTEN</p>
                            <p class="text-xs text-gray-500">CR < 0.1</p>
                        @else
                            <p class="text-lg font-bold text-red-600">✗ TIDAK KONSISTEN</p>
                            <p class="text-xs text-gray-500">CR ≥ 0.1 - Revisi perbandingan</p>
                        @endif
                    </div>
                    <div class="bg-white rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-1">Total Bobot</p>
                        @php
                            $totalWeight = array_sum(session('weights')['weights']);
                        @endphp
                        <p class="text-2xl font-bold {{ abs($totalWeight - 1.0) < 0.001 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($totalWeight, 4) }}
                        </p>
                        <p class="text-xs text-gray-500">{{ abs($totalWeight - 1.0) < 0.001 ? '✓ Valid' : '✗ Harus = 1.0' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Info Box -->
<div class="mb-6 bg-gradient-to-r from-purple-50 to-pink-50 border-l-4 border-purple-500 p-6 rounded-r-xl">
    <h3 class="font-bold text-purple-900 mb-3 flex items-center gap-2">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        📊 Cara Menggunakan
    </h3>
    <div class="text-sm text-purple-800 space-y-2">
        <p><strong>Pertanyaan:</strong> "Seberapa penting kriteria A dibanding kriteria B?"</p>
        <p><strong>Pilih salah satu:</strong></p>
        <ul class="list-disc list-inside ml-4 space-y-1">
            <li><strong>Sama penting</strong> - Kedua kriteria memiliki kepentingan yang sama</li>
            <li><strong>Sedikit lebih penting</strong> - Salah satu sedikit lebih penting</li>
            <li><strong>Lebih penting</strong> - Salah satu jelas lebih penting</li>
            <li><strong>Sangat lebih penting</strong> - Salah satu sangat lebih penting</li>
            <li><strong>Mutlak lebih penting</strong> - Salah satu mutlak lebih penting</li>
        </ul>
    </div>
</div>

<form action="{{ route('ahp.storeComparison') }}" method="POST">
    @csrf
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">Bandingkan Setiap Pasangan Kriteria</h2>
            <p class="text-sm text-gray-500 mt-1">Pilih kriteria mana yang lebih penting dan seberapa penting</p>
        </div>

        <div class="p-6 space-y-6">
            @foreach($criteria as $i => $crit1)
                @foreach($criteria as $j => $crit2)
                    @if($i < $j)
                    <div class="bg-gradient-to-r from-gray-50 to-white border border-gray-200 rounded-xl p-6">
                        <div class="flex flex-col md:flex-row items-center gap-4">
                            <!-- Kriteria 1 -->
                            <div class="flex-1 text-center md:text-right">
                                <div class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-lg font-semibold">
                                    {{ $crit1->code }}
                                </div>
                                <p class="mt-2 font-medium text-gray-900">{{ $crit1->name }}</p>
                                <p class="text-xs text-gray-500">{{ $crit1->description }}</p>
                            </div>

                            <!-- VS -->
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                    VS
                                </div>
                            </div>

                            <!-- Kriteria 2 -->
                            <div class="flex-1 text-center md:text-left">
                                <div class="inline-block px-4 py-2 bg-green-100 text-green-800 rounded-lg font-semibold">
                                    {{ $crit2->code }}
                                </div>
                                <p class="mt-2 font-medium text-gray-900">{{ $crit2->name }}</p>
                                <p class="text-xs text-gray-500">{{ $crit2->description }}</p>
                            </div>
                        </div>

                        <!-- Dropdown Pilihan -->
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pilih kriteria mana yang lebih penting:
                            </label>
                            @php
                                $currentValue = $comparisons->get($crit1->id . '-' . $crit2->id)?->value ?? 1;
                            @endphp
                            <select name="comparison[{{ $crit1->id }}_{{ $crit2->id }}]" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm font-medium">
                                <option value="9" {{ $currentValue == 9 ? 'selected' : '' }}>{{ $crit1->code }} MUTLAK lebih penting dari {{ $crit2->code }}</option>
                                <option value="7" {{ $currentValue == 7 ? 'selected' : '' }}>{{ $crit1->code }} SANGAT lebih penting dari {{ $crit2->code }}</option>
                                <option value="5" {{ $currentValue == 5 ? 'selected' : '' }}>{{ $crit1->code }} LEBIH penting dari {{ $crit2->code }}</option>
                                <option value="3" {{ $currentValue == 3 ? 'selected' : '' }}>{{ $crit1->code }} SEDIKIT lebih penting dari {{ $crit2->code }}</option>
                                <option value="1" {{ $currentValue == 1 ? 'selected' : '' }}>{{ $crit1->code }} dan {{ $crit2->code }} SAMA penting</option>
                                <option value="0.333" {{ abs($currentValue - 0.333) < 0.01 ? 'selected' : '' }}>{{ $crit2->code }} SEDIKIT lebih penting dari {{ $crit1->code }}</option>
                                <option value="0.2" {{ $currentValue == 0.2 ? 'selected' : '' }}>{{ $crit2->code }} LEBIH penting dari {{ $crit1->code }}</option>
                                <option value="0.143" {{ abs($currentValue - 0.143) < 0.01 ? 'selected' : '' }}>{{ $crit2->code }} SANGAT lebih penting dari {{ $crit1->code }}</option>
                                <option value="0.111" {{ abs($currentValue - 0.111) < 0.01 ? 'selected' : '' }}>{{ $crit2->code }} MUTLAK lebih penting dari {{ $crit1->code }}</option>
                            </select>
                        </div>
                    </div>
                    @endif
                @endforeach
            @endforeach
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 gradient-primary text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
            </svg>
            Simpan Perbandingan
        </button>
    </div>
</form>

<form action="{{ route('ahp.calculateWeights') }}" method="POST" class="mt-4">
    @csrf
    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 gradient-success text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        Hitung Bobot Kriteria
    </button>
</form>

@if($criteria->count() > 0)
<div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
        <h3 class="font-bold text-gray-900">Bobot Kriteria Saat Ini</h3>
        <p class="text-sm text-gray-500 mt-1">Hasil perhitungan bobot menggunakan metode AHP</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Kriteria</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Bobot</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Persentase</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($criteria as $criterion)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg font-semibold text-sm">
                            {{ $criterion->code }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-900">{{ $criterion->name }}</p>
                        <p class="text-xs text-gray-500">{{ $criterion->type === 'benefit' ? 'Benefit' : 'Cost' }}</p>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-lg font-bold text-purple-600">{{ number_format($criterion->weight, 4) }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <div class="flex-1 max-w-xs bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: {{ $criterion->weight * 100 }}%"></div>
                            </div>
                            <span class="text-sm font-semibold text-gray-700">{{ number_format($criterion->weight * 100, 1) }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
