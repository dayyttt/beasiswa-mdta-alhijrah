@extends('layouts.app')

@section('title', 'Penilaian Beasiswa')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Penilaian Beasiswa</h1>

    <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-6">
        <h3 class="font-bold mb-2">Data Siswa:</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p><strong>NIS:</strong> {{ $application->student->nis }}</p>
                <p><strong>Nama:</strong> {{ $application->student->name }}</p>
                <p><strong>Kelas:</strong> {{ $application->student->class }}</p>
            </div>
            <div>
                <p><strong>Periode:</strong> {{ $application->period->name }}</p>
                <p><strong>Tanggal Daftar:</strong> {{ $application->application_date->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    <form action="{{ route('applications.storeAssessment', $application) }}" method="POST">
        @csrf

        <div class="space-y-6">
            @foreach($criteria as $criterion)
            <div class="border rounded-lg p-4 {{ $criterion->type === 'cost' ? 'bg-red-50' : 'bg-green-50' }}">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <h3 class="font-bold text-lg">{{ $criterion->name }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $criterion->description }}</p>
                        <div class="mt-2 flex items-center gap-4">
                            <span class="text-xs px-2 py-1 rounded {{ $criterion->type === 'benefit' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                {{ $criterion->type === 'benefit' ? 'Benefit (Semakin tinggi semakin baik)' : 'Cost (Semakin rendah semakin prioritas)' }}
                            </span>
                            <span class="text-xs px-2 py-1 rounded bg-blue-200 text-blue-800">
                                Bobot: {{ number_format($criterion->weight * 100, 0) }}%
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    @if($criterion->code === 'C1')
                        <!-- Nilai Rapor -->
                        <label class="block text-sm font-medium mb-2">Nilai (0-100)</label>
                        <input type="number" 
                            name="criteria[{{ $criterion->id }}]" 
                            value="{{ old('criteria.' . $criterion->id, $assessments->get($criterion->id)?->value) }}"
                            step="0.1" min="0" max="100"
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: 85.5"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Masukkan rata-rata nilai rapor semester terakhir</p>
                    
                    @elseif($criterion->code === 'C2')
                        <!-- Penghasilan Orang Tua -->
                        <label class="block text-sm font-medium mb-2">Penghasilan Orang Tua per Bulan</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-gray-500 font-medium">Rp</span>
                            <input type="text" 
                                id="penghasilan_display"
                                class="w-full pl-12 pr-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="2.500.000"
                                oninput="formatRupiah(this)"
                                required>
                            <input type="hidden" 
                                name="criteria[{{ $criterion->id }}]" 
                                id="penghasilan_value"
                                value="{{ old('criteria.' . $criterion->id, $assessments->get($criterion->id)?->value) }}">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            <strong>Masukkan penghasilan dalam rupiah penuh</strong>
                        </p>
                        <div class="mt-2 p-3 bg-blue-50 rounded-lg">
                            <p class="text-xs font-semibold text-blue-800 mb-1">Contoh Input:</p>
                            <ul class="text-xs text-blue-700 space-y-1">
                                <li>• Ketik: <strong>1500000</strong> → Tampil: Rp 1.500.000</li>
                                <li>• Ketik: <strong>2000000</strong> → Tampil: Rp 2.000.000</li>
                                <li>• Ketik: <strong>2500000</strong> → Tampil: Rp 2.500.000</li>
                                <li>• Ketik: <strong>3500000</strong> → Tampil: Rp 3.500.000</li>
                            </ul>
                        </div>
                        <div class="mt-2 text-xs">
                            <p class="font-medium">Kategori:</p>
                            <ul class="list-disc list-inside text-gray-600">
                                <li>&lt; Rp 2.000.000: Sangat Membutuhkan</li>
                                <li>Rp 2.000.000 - Rp 3.000.000: Membutuhkan</li>
                                <li>Rp 3.000.000 - Rp 4.000.000: Cukup Mampu</li>
                                <li>&gt; Rp 4.000.000: Mampu</li>
                            </ul>
                        </div>
                        
                        <script>
                        // Set nilai awal jika ada
                        document.addEventListener('DOMContentLoaded', function() {
                            const hiddenValue = document.getElementById('penghasilan_value').value;
                            if (hiddenValue) {
                                // Konversi dari juta ke rupiah untuk display
                                const rupiahValue = parseFloat(hiddenValue) * 1000000;
                                const displayInput = document.getElementById('penghasilan_display');
                                displayInput.value = formatNumber(rupiahValue);
                            }
                        });

                        function formatRupiah(input) {
                            // Hapus semua karakter non-digit
                            let value = input.value.replace(/\D/g, '');
                            
                            // Format dengan titik pemisah ribuan
                            input.value = formatNumber(value);
                            
                            // Simpan nilai dalam juta ke hidden input
                            const nilaiJuta = value ? (parseInt(value) / 1000000).toFixed(2) : '';
                            document.getElementById('penghasilan_value').value = nilaiJuta;
                        }

                        function formatNumber(num) {
                            if (!num) return '';
                            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        }
                        </script>
                    
                    @elseif($criterion->code === 'C3')
                        <!-- Jumlah Tanggungan -->
                        <label class="block text-sm font-medium mb-2">Jumlah Anak/Tanggungan</label>
                        <input type="number" 
                            name="criteria[{{ $criterion->id }}]" 
                            value="{{ old('criteria.' . $criterion->id, $assessments->get($criterion->id)?->value) }}"
                            min="1" max="20"
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: 3"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Jumlah anak dalam keluarga (termasuk yang masih sekolah)</p>
                        <div class="mt-2 text-xs">
                            <p class="font-medium">Kategori:</p>
                            <ul class="list-disc list-inside text-gray-600">
                                <li>1-2 anak: Tanggungan Sedikit</li>
                                <li>3-4 anak: Tanggungan Sedang</li>
                                <li>5+ anak: Tanggungan Banyak</li>
                            </ul>
                        </div>
                    
                    @elseif($criterion->code === 'C4')
                        <!-- Kehadiran -->
                        <label class="block text-sm font-medium mb-2">Persentase Kehadiran (%)</label>
                        <input type="number" 
                            name="criteria[{{ $criterion->id }}]" 
                            value="{{ old('criteria.' . $criterion->id, $assessments->get($criterion->id)?->value) }}"
                            step="0.1" min="0" max="100"
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: 95.0"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Persentase kehadiran semester terakhir</p>
                        <div class="mt-2 text-xs">
                            <p class="font-medium">Kategori:</p>
                            <ul class="list-disc list-inside text-gray-600">
                                <li>95-100%: Sangat Rajin</li>
                                <li>85-94%: Rajin</li>
                                <li>75-84%: Cukup</li>
                                <li>&lt; 75%: Kurang</li>
                            </ul>
                        </div>
                    
                    @else
                        <!-- Default input untuk kriteria lain -->
                        <label class="block text-sm font-medium mb-2">Nilai</label>
                        <input type="number" 
                            name="criteria[{{ $criterion->id }}]" 
                            value="{{ old('criteria.' . $criterion->id, $assessments->get($criterion->id)?->value) }}"
                            step="0.1" min="0"
                            class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded">
            <h4 class="font-bold mb-2">⚠️ Catatan Penting:</h4>
            <ul class="text-sm space-y-1 list-disc list-inside">
                <li><strong>Penghasilan Orang Tua</strong> adalah kriteria COST: semakin rendah semakin prioritas</li>
                <li><strong>Jumlah Tanggungan</strong> adalah kriteria BENEFIT: semakin banyak semakin prioritas</li>
                <li>Pastikan data yang diinput sudah terverifikasi dan akurat</li>
                <li>Simpan bukti pendukung (slip gaji, rapor, kartu keluarga)</li>
            </ul>
        </div>

        <div class="flex gap-2 mt-6">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Simpan Penilaian
            </button>
            <a href="{{ route('applications.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
