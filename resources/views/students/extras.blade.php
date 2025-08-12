@extends('layouts.app')

@section('title','Kelola Ekstrakurikuler Siswa')

@section('content')
  <h1 class="text-2xl font-bold mb-4">{{ $student->full_name }}</h1>

  <form action="{{ route('students.extras.store', $student) }}" method="POST" class="bg-white p-4 shadow mb-6">
    @csrf
    <div class="flex gap-4 items-end">
      <div>
        <label>Ekstrakurikuler</label>
        <select name="extracurricular_id" class="border p-2">
          @foreach($extras as $extra)
            <option value="{{ $extra->id }}">{{ $extra->name }}</option>
          @endforeach
        </select>
        @error('extracurricular_id')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Tahun Mulai</label>
        <input type="number" name="start_year" class="border p-2" value="{{ old('start_year', date('Y')) }}"/>
        @error('start_year')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <button class="bg-green-600 text-white px-3 py-2 rounded">Tambah Ekstrakurikuler</button>
    </div>
  </form>

  <h2 class="text-xl font-semibold mb-2">Ekstrakurikuler yang Diikuti</h2>
  <ul class="bg-white p-4 shadow">
    @forelse($student->extracurriculars as $extra)
      <li class="flex justify-between border-b py-2">
        <span>{{ $extra->name }} — mulai {{ $extra->pivot->start_year }}</span>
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
