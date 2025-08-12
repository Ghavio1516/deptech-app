@extends('layouts.app')

@section('title','Ekstrakurikuler')

@section('content')
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Daftar Ekstrakurikuler</h1>
    <a href="{{ route('extracurriculars.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded">Tambah</a>
  </div>

  <table class="w-full bg-white shadow">
    <thead>
      <tr class="text-left">
        <th class="p-2">Nama Ekstrakurikuler</th>
        <th class="p-2">Penanggung Jawab</th>
        <th class="p-2">Status</th>
        <th class="p-2">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $item)
      <tr class="border-t">
        <td class="p-2">{{ $item->name }}</td>
        <td class="p-2">{{ $item->pic_name }}</td>
        <td class="p-2">{{ $item->status }}</td>
        <td class="p-2 text-right">
          <a href="{{ route('extracurriculars.edit', $item) }}" class="px-2 py-1 bg-blue-600 text-white rounded">Edit</a>
          <form action="{{ route('extracurriculars.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ekstrakurikuler?')">
            @csrf @method('DELETE')
            <button class="px-2 py-1 bg-red-600 text-white rounded">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  
  <div class="mt-4">{{ $items->links() }}</div>
@endsection
