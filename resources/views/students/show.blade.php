@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
    <h1 class="text-2xl font-bold mb-4">{{ $student->full_name }}</h1>

    <div>
        <h2 class="text-xl font-semibold">Data Siswa</h2>
        <p><strong>Nama:</strong> {{ $student->full_name }}</p>
        <p><strong>Nomor HP:</strong> {{ $student->phone }}</p>
        <p><strong>NIS:</strong> {{ $student->nis }}</p>
        <p><strong>Alamat:</strong> {{ $student->address }}</p>
        <p><strong>Jenis Kelamin:</strong> {{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
        
        @if($student->photo_path)
            <p><strong>Foto:</strong></p>
            <img src="{{ asset('storage/' . $student->photo_path) }}" alt="Foto Siswa" class="w-32 h-32 object-cover mt-2">
        @else
            <p><strong>Foto:</strong> Tidak ada foto yang diunggah.</p>
        @endif
    </div>

    <h2 class="text-xl font-semibold mt-4">Ekstrakurikuler yang Diikuti</h2>
    <ul class="bg-white p-4 shadow">
        @forelse($student->extracurriculars as $extra)
            <li class="flex justify-between border-b py-2">
                <span>{{ $extra->name }} — mulai pada {{ \Carbon\Carbon::parse($extra->pivot->start_date)->format('d M Y') }}</span>
                <form action="{{ route('students.extras.destroy', [$student, $extra]) }}" method="POST" onsubmit="return confirm('Hapus ekstrakurikuler ini dari siswa?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-600 text-white px-2 py-1 rounded">Hapus</button>
                </form>
            </li>
        @empty
            <li><em>Belum ada ekstrakurikuler.</em></li>
        @endforelse
    </ul>
@endsection
