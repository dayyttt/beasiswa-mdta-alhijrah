@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Selamat Datang di Sistem Beasiswa MDTA Al-Hijrah! 👋</h1>
        <p class="text-slate-500">Kelola data beasiswa dan pantau proses seleksi dengan mudah.</p>
    </div>
    <div class="flex items-center gap-3 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <div class="relative w-12 h-12">
            <svg class="w-full h-full" viewBox="0 0 36 36">
                <path class="text-slate-100 stroke-current" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-width="3"></path>
                <path class="text-blue-600 stroke-current" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke-dasharray="{{ \App\Models\Criteria::where('is_active', true)->count() > 0 ? 100 : 0 }}, 100" stroke-linecap="round" stroke-width="3"></path>
            </svg>
            <div class="absolute inset-0 flex items-center justify-center text-[10px] font-bold">
                {{ \App\Models\Criteria::where('is_active', true)->count() > 0 ? '100' : '0' }}%
            </div>
        </div>
        <div>
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Setup Sistem</p>
            <p class="text-sm font-bold text-blue-600 hover:underline cursor-pointer">
                {{ \App\Models\Criteria::where('is_active', true)->count() > 0 ? 'Sistem Siap' : 'Setup Kriteria' }} →
            </p>
        </div>
    </div>
</div>

<!-- Statistics Board -->
<section class="mb-10">
    <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
        <span class="text-blue-600">📊</span> Statistik Sistem
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Siswa -->
        <div class="bg-white p-6 rounded-xl border-l-4 border-blue-600 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <span class="text-2xl">👨‍🎓</span>
                </div>
                <span class="text-2xl font-bold">{{ \App\Models\Student::count() }}</span>
            </div>
            <h3 class="font-semibold text-slate-700">Total Siswa</h3>
            <p class="text-xs text-slate-400 mt-1">Siswa terdaftar</p>
        </div>

        <!-- Periode Aktif -->
        <div class="bg-white p-6 rounded-xl border-l-4 border-emerald-500 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-emerald-100 rounded-lg">
                    <span class="text-2xl">📅</span>
                </div>
                <span class="text-2xl font-bold">{{ \App\Models\Period::where('status', 'open')->count() }}</span>
            </div>
            <h3 class="font-semibold text-slate-700">Periode Aktif</h3>
            <p class="text-xs text-slate-400 mt-1">Periode terbuka</p>
        </div>

        <!-- Total Pendaftaran -->
        <div class="bg-white p-6 rounded-xl border-l-4 border-yellow-500 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <span class="text-2xl">📝</span>
                </div>
                <span class="text-2xl font-bold">{{ \App\Models\Application::count() }}</span>
            </div>
            <h3 class="font-semibold text-slate-700">Total Pendaftaran</h3>
            <p class="text-xs text-slate-400 mt-1">Semua periode</p>
        </div>

        <!-- Kriteria Aktif -->
        <div class="bg-white p-6 rounded-xl border-l-4 border-purple-500 shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <span class="text-2xl">⚖️</span>
                </div>
                <span class="text-2xl font-bold">{{ \App\Models\Criteria::where('is_active', true)->count() }}</span>
            </div>
            <h3 class="font-semibold text-slate-700">Kriteria Aktif</h3>
            <p class="text-xs text-slate-400 mt-1">Kriteria penilaian</p>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content (Left/Main Column) -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Tentang Sistem -->
        <div>
            <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                <span class="text-blue-600">ℹ️</span> Tentang Sistem
            </h2>
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
                <p class="text-slate-700 mb-4">
                    Sistem Beasiswa MDTA Al-Hijrah menggunakan dua metode pengambilan keputusan:
                </p>
                <ul class="list-disc list-inside space-y-2 text-slate-700 mb-4">
                    <li><strong>AHP (Analytical Hierarchy Process)</strong> - Metode perbandingan berpasangan untuk menentukan bobot kriteria</li>
                    <li><strong>SAW (Simple Additive Weighting)</strong> - Metode penjumlahan terbobot untuk perangkingan</li>
                </ul>
                
                <h3 class="font-bold mt-4 mb-3">Kriteria Penilaian:</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center gap-2 p-2 bg-green-50 rounded">
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">40%</span>
                        <span><strong>Penghasilan Orang Tua</strong> (Cost - semakin rendah semakin prioritas)</span>
                    </div>
                    <div class="flex items-center gap-2 p-2 bg-blue-50 rounded">
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-bold">30%</span>
                        <span><strong>Nilai Rapor</strong> (Benefit - semakin tinggi semakin baik)</span>
                    </div>
                    <div class="flex items-center gap-2 p-2 bg-yellow-50 rounded">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-bold">20%</span>
                        <span><strong>Jumlah Tanggungan</strong> (Benefit - semakin banyak semakin prioritas)</span>
                    </div>
                    <div class="flex items-center gap-2 p-2 bg-purple-50 rounded">
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-bold">10%</span>
                        <span><strong>Kehadiran</strong> (Benefit - semakin tinggi semakin baik)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Utama -->
        <div>
            <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                <span class="text-blue-600">🎯</span> Menu Utama
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('students.index') }}" class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl p-5 text-white relative overflow-hidden group cursor-pointer hover:shadow-lg transition-shadow">
                    <div class="relative z-10">
                        <span class="px-2 py-1 bg-white/20 backdrop-blur-md rounded text-[10px] font-bold uppercase mb-3 inline-block">Data Master</span>
                        <h4 class="font-bold text-lg mb-1 leading-tight">Kelola Data Siswa</h4>
                        <p class="text-blue-100 text-xs mb-4">Tambah, edit, hapus data siswa</p>
                    </div>
                    <span class="text-6xl absolute -right-2 -bottom-2 opacity-10 group-hover:scale-110 transition-transform">👨‍🎓</span>
                </a>

                <a href="{{ route('criteria.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 hover:border-blue-600 hover:shadow-md transition-all cursor-pointer">
                    <span class="px-2 py-1 bg-slate-100 text-slate-500 rounded text-[10px] font-bold uppercase mb-3 inline-block">Penilaian</span>
                    <h4 class="font-bold text-slate-900 text-lg mb-1 leading-tight">Kelola Kriteria</h4>
                    <p class="text-slate-500 text-xs mb-4">Setup kriteria penilaian</p>
                    <span class="text-4xl">⚖️</span>
                </a>

                <a href="{{ route('periods.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 hover:border-blue-600 hover:shadow-md transition-all cursor-pointer">
                    <span class="px-2 py-1 bg-slate-100 text-slate-500 rounded text-[10px] font-bold uppercase mb-3 inline-block">Periode</span>
                    <h4 class="font-bold text-slate-900 text-lg mb-1 leading-tight">Kelola Periode</h4>
                    <p class="text-slate-500 text-xs mb-4">Buat periode beasiswa baru</p>
                    <span class="text-4xl">📅</span>
                </a>

                <a href="{{ route('applications.index') }}" class="bg-white border border-slate-200 rounded-xl p-5 hover:border-blue-600 hover:shadow-md transition-all cursor-pointer">
                    <span class="px-2 py-1 bg-slate-100 text-slate-500 rounded text-[10px] font-bold uppercase mb-3 inline-block">Pendaftaran</span>
                    <h4 class="font-bold text-slate-900 text-lg mb-1 leading-tight">Kelola Pendaftaran</h4>
                    <p class="text-slate-500 text-xs mb-4">Daftar & nilai siswa</p>
                    <span class="text-4xl">📝</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Sidebar / Quick Actions -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
            <h3 class="font-bold mb-4 text-slate-900">Aksi Cepat</h3>
            <div class="space-y-3">
                <a class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-slate-600 transition-colors" href="{{ route('ahp.comparison') }}">
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                        <span class="text-sm">🔢</span>
                    </div>
                    <span class="text-sm font-medium">Perbandingan AHP</span>
                </a>
                <a class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-slate-600 transition-colors" href="{{ route('ahp.ranking') }}">
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                        <span class="text-sm">🏆</span>
                    </div>
                    <span class="text-sm font-medium">Ranking AHP</span>
                </a>
                <a class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-slate-600 transition-colors" href="{{ route('saw.ranking') }}">
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                        <span class="text-sm">🏆</span>
                    </div>
                    <span class="text-sm font-medium">Ranking SAW</span>
                </a>
                <a class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-slate-600 transition-colors" href="{{ route('students.create') }}">
                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center">
                        <span class="text-sm">➕</span>
                    </div>
                    <span class="text-sm font-medium">Tambah Siswa Baru</span>
                </a>
            </div>
        </div>

        <!-- Periode Aktif -->
        @php
            $activePeriods = \App\Models\Period::where('status', 'open')->latest()->take(2)->get();
        @endphp
        @if($activePeriods->count() > 0)
        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-sm">
            <h3 class="font-bold mb-4 text-slate-900">Periode Aktif</h3>
            <div class="space-y-4">
                @foreach($activePeriods as $period)
                <div class="flex gap-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-green-50 text-green-600 rounded-lg flex flex-col items-center justify-center leading-none">
                        <span class="text-[10px] font-bold uppercase">{{ $period->start_date->format('M') }}</span>
                        <span class="text-lg font-bold">{{ $period->start_date->format('d') }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold leading-tight">{{ $period->name }}</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Kuota: {{ $period->quota }} siswa</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Help Banner -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
            <h4 class="font-bold text-blue-600 mb-2">Butuh Bantuan?</h4>
            <p class="text-xs text-slate-500 mb-4 leading-relaxed">Punya kendala dalam menggunakan sistem? Lihat dokumentasi lengkap kami.</p>
            <a href="#" class="block w-full py-2 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 text-center">Lihat Dokumentasi</a>
        </div>
    </div>
</div>
@endsection
