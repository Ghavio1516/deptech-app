@extends('layouts.app')

@section('title','Edit Siswa')

@section('content')
  <h1 class="text-2xl font-bold mb-4">Edit Siswa</h1>

  <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow max-w-xl">
    @csrf @method('PUT')
    
    <div class="grid gap-3">
      <div>
        <label>Nama Depan</label>
        <input type="text" name="first_name" class="border p-2 w-full" value="{{ old('first_name', $student->first_name) }}">
        @error('first_name')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Nama Belakang</label>
        <input type="text" name="last_name" class="border p-2 w-full" value="{{ old('last_name', $student->last_name) }}">
        @error('last_name')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>NIS</label>
        <input type="text" name="nis" class="border p-2 w-full" value="{{ old('nis', $student->nis) }}">
        @error('nis')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Nomor HP</label>
        <input type="text" name="phone" class="border p-2 w-full" value="{{ old('phone', $student->phone) }}">
        @error('phone')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Alamat</label>
        <textarea name="address" class="border p-2 w-full">{{ old('address', $student->address) }}</textarea>
        @error('address')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Jenis Kelamin</label>
        <select name="gender" class="border p-2 w-full">
          <option value="L" @selected(old('gender', $student->gender) == 'L')>Laki-laki</option>
          <option value="P" @selected(old('gender', $student->gender) == 'P')>Perempuan</option>
        </select>
        @error('gender')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Foto</label>
        <input type="file" name="photo" class="border p-2 w-full">
        @error('photo')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <button class="bg-blue-600 text-white px-3 py-2 rounded">Simpan</button>
    </div>
  </form>
@endsection
