@extends('layouts.app')

@section('title', 'Tambah Ekstrakurikuler')

@section('content')
  <h1 class="text-2xl font-bold mb-4">Tambah Ekstrakurikuler</h1>

  <form action="{{ route('extracurriculars.store') }}" method="POST" class="bg-white p-4 shadow max-w-xl">
    @csrf

    <div class="grid gap-3">
      <div>
        <label>Nama Ekstrakurikuler</label>
        <input type="text" name="name" class="border p-2 w-full" value="{{ old('name') }}">
        @error('name')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Penanggung Jawab</label>
        <input type="text" name="pic_name" class="border p-2 w-full" value="{{ old('pic_name') }}">
        @error('pic_name')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Status</label>
        <select name="status" class="border p-2 w-full">
          <option value="aktif" @selected(old('status') == 'aktif')>Aktif</option>
          <option value="nonaktif" @selected(old('status') == 'nonaktif')>Nonaktif</option>
        </select>
        @error('status')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <button class="bg-blue-600 text-white px-3 py-2 rounded">Simpan</button>
    </div>
  </form>
@endsection
