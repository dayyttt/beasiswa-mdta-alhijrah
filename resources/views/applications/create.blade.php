@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Tambah Pendaftaran Beasiswa</h1>

    <form action="{{ route('applications.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Periode Beasiswa</label>
            <select name="period_id" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">-- Pilih Periode --</option>
                @foreach($periods as $period)
                    <option value="{{ $period->id }}" {{ old('period_id') == $period->id ? 'selected' : '' }}>
                        {{ $period->name }} ({{ $period->year }}) - Kuota: {{ $period->quota }}
                    </option>
                @endforeach
            </select>
            @error('period_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Siswa</label>
            <select name="student_id" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->nis }} - {{ $student->name }} ({{ $student->class }})
                    </option>
                @endforeach
            </select>
            @error('student_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Tanggal Pendaftaran</label>
            <input type="date" name="application_date" value="{{ old('application_date', date('Y-m-d')) }}" 
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('application_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Catatan (Opsional)</label>
            <textarea name="notes" rows="3" 
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('applications.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                Batal
            </a>
        </div>
    </form>

    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded">
        <h3 class="font-bold mb-2">ℹ️ Informasi:</h3>
        <ul class="text-sm space-y-1 list-disc list-inside">
            <li>Setelah mendaftar, lakukan penilaian untuk setiap kriteria</li>
            <li>Pastikan periode beasiswa masih aktif/terbuka</li>
            <li>Satu siswa hanya bisa mendaftar sekali per periode</li>
        </ul>
    </div>
</div>
@endsection
