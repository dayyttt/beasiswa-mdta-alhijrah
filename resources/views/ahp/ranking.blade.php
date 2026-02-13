@extends('layouts.app')

@section('title', 'Ranking AHP')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Ranking Beasiswa - Metode AHP</h1>

    <form method="GET" class="mb-6">
        <div class="flex gap-4 items-end">
            <div class="flex-1">
                <label class="block text-gray-700 font-medium mb-2">Pilih Periode</label>
                <select name="period_id" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Periode --</option>
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}" {{ $selectedPeriod == $period->id ? 'selected' : '' }}>
                            {{ $period->name }} ({{ $period->year }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Hitung Ranking
            </button>
        </div>
    </form>

    @if($results)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rank</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Skor</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($results as $index => $result)
                        @php
                            $application = \App\Models\Application::with('student')->find($result['application_id']);
                        @endphp
                        <tr class="{{ $index < 3 ? 'bg-yellow-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-lg">{{ $index + 1 }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $application->student->nis }}</td>
                            <td class="px-6 py-4">{{ $application->student->name }}</td>
                            <td class="px-6 py-4">{{ $application->student->class }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-blue-600">{{ number_format($result['score'], 4) }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 p-4 bg-gray-50 rounded">
            <p class="text-sm text-gray-600">
                <strong>Catatan:</strong> Ranking dihitung menggunakan metode AHP (Analytical Hierarchy Process) 
                dengan bobot kriteria yang telah ditentukan melalui perbandingan berpasangan.
            </p>
        </div>
    @endif
</div>
@endsection
