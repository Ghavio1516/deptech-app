@extends('layouts.app')

@section('title','Data Siswa')

@section('content')
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Data Siswa</h1>
    <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Tambah</a>
  </div>
  
  <table class="w-full bg-white shadow">
    <thead>
      <tr class="text-left">
        <th class="p-2">Foto</th>
        <th class="p-2">Nama</th>
        <th class="p-2">NIS</th>
        <th class="p-2">Gender</th>
        <th class="p-2">Ekstrakurikuler</th>
        <th class="p-2">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($students as $s)
      <tr class="border-t">
        <td class="p-2">
          @if($s->photo_path)
            <img src="{{ asset('storage/'.$s->photo_path) }}" class="w-12 h-12 object-cover rounded" />
          @endif
        </td>
        <td class="p-2"><a href="{{ route('students.show', $s) }}" class="underline">{{ $s->full_name }}</a></td>
        <td class="p-2">{{ $s->nis }}</td>
        <td class="p-2">{{ $s->gender }}</td>
        <td class="p-2">
          @forelse($s->extracurriculars as $e)
            <span class="inline-block bg-gray-100 px-2 py-1 mr-1 mb-1 rounded">{{ $e->name }} ({{ $e->pivot->start_year }})</span>
          @empty
            <em>-</em>
          @endforelse
        </td>
        <td class="p-2 text-right">
          <a href="{{ route('students.extras.create', $s) }}" class="px-2 py-1 bg-amber-500 text-white rounded">Ekstra</a>
          <a href="{{ route('students.edit', $s) }}" class="px-2 py-1 bg-blue-600 text-white rounded">Edit</a>
          <form action="{{ route('students.destroy', $s) }}" method="POST" class="inline" onsubmit="return confirm('Hapus siswa?')">
            @csrf @method('DELETE')
            <button class="px-2 py-1 bg-red-600 text-white rounded">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  
  <div class="mt-4">{{ $students->links() }}</div>
@endsection
