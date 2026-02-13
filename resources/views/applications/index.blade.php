@extends('layouts.app')

@section('title', 'Kelola Pendaftaran')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Kelola Pendaftaran Beasiswa</h1>
        <a href="{{ route('applications.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Pendaftaran
        </a>
    </div>

    <!-- Info Box -->
    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-blue-900 mb-2">📋 Penjelasan Status Persetujuan:</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li><strong>⏳ Pending:</strong> Pendaftaran menunggu persetujuan. Lakukan penilaian terlebih dahulu, lalu ubah status.</li>
                    <li><strong>✅ Disetujui:</strong> Pendaftaran disetujui dan siswa lolos seleksi beasiswa.</li>
                    <li><strong>❌ Ditolak:</strong> Pendaftaran ditolak, siswa tidak lolos seleksi.</li>
                </ul>
                <p class="text-xs text-blue-700 mt-2">💡 <strong>Tip:</strong> Klik dropdown pada kolom "Status Persetujuan" untuk mengubah status secara langsung.</p>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Persetujuan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status Penilaian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($applications as $application)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $application->student->nis }}</td>
                    <td class="px-6 py-4">{{ $application->student->name }}</td>
                    <td class="px-6 py-4">{{ $application->student->class }}</td>
                    <td class="px-6 py-4">{{ $application->period->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $application->application_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <form action="{{ route('applications.update', $application) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="period_id" value="{{ $application->period_id }}">
                            <input type="hidden" name="student_id" value="{{ $application->student_id }}">
                            <input type="hidden" name="application_date" value="{{ $application->application_date->format('Y-m-d') }}">
                            <input type="hidden" name="notes" value="{{ $application->notes }}">
                            
                            <select name="status" onchange="this.form.submit()" 
                                class="text-xs font-medium rounded-full px-3 py-1 border-0 cursor-pointer
                                {{ $application->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $application->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                                {{ $application->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                <option value="approved" {{ $application->status === 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
                                <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>❌ Ditolak</option>
                            </select>
                        </form>
                        <p class="text-xs text-gray-500 mt-1">
                            @if($application->status === 'pending')
                                Menunggu persetujuan
                            @elseif($application->status === 'approved')
                                Lolos seleksi
                            @else
                                Tidak lolos seleksi
                            @endif
                        </p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $totalKriteria = \App\Models\Criteria::where('is_active', true)->count();
                            $sudahDinilai = $application->assessments->count();
                        @endphp
                        @if($sudahDinilai > 0)
                            @if($sudahDinilai == $totalKriteria)
                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium bg-green-50 text-green-700 rounded-full">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Lengkap ({{ $sudahDinilai }}/{{ $totalKriteria }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium bg-yellow-50 text-yellow-700 rounded-full">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    Belum Lengkap ({{ $sudahDinilai }}/{{ $totalKriteria }})
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium bg-red-50 text-red-700 rounded-full">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                Belum Dinilai
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @php
                            $totalKriteria = \App\Models\Criteria::where('is_active', true)->count();
                            $sudahDinilai = $application->assessments->count();
                        @endphp
                        <a href="{{ route('applications.assess', $application) }}" 
                           class="inline-flex items-center gap-1 px-3 py-1.5 {{ $sudahDinilai > 0 ? 'bg-blue-50 text-blue-700 hover:bg-blue-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($sudahDinilai > 0)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                @endif
                            </svg>
                            {{ $sudahDinilai > 0 ? 'Edit Nilai' : 'Beri Nilai' }}
                        </a>
                        <a href="{{ route('applications.edit', $application) }}" 
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors ml-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </a>
                        <form action="{{ route('applications.destroy', $application) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pendaftaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors ml-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">Belum ada data pendaftaran</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $applications->links() }}
    </div>
</div>
@endsection
