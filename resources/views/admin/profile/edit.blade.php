@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
  <h1 class="text-2xl font-bold mb-4">Edit Profil</h1>

  <form action="{{ route('admin.profile.update') }}" method="POST" class="bg-white p-4 shadow max-w-xl">
    @csrf @method('PUT')
    
    <div class="grid gap-3">
      <div>
        <label>Nama Depan</label>
        <input type="text" name="first_name" class="border p-2 w-full" value="{{ old('first_name', $user->first_name) }}">
        @error('first_name')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Nama Belakang</label>
        <input type="text" name="last_name" class="border p-2 w-full" value="{{ old('last_name', $user->last_name) }}">
        @error('last_name')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Email</label>
        <input type="email" name="email" class="border p-2 w-full" value="{{ old('email', $user->email) }}">
        @error('email')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="birth_date" class="border p-2 w-full" value="{{ old('birth_date', optional($user->birth_date)->format('Y-m-d')) }}">
        @error('birth_date')<div class="text-red-600">{{ $message }}</div>@enderror
      </div>

      <div>
        <label>Jenis Kelamin</label>
        <select name="gender" class="border p-2 w-full">
          <option value="L" @selected(old('gender', $user->gender) === 'L')>Laki-laki</option>
          <option value="P" @selected(old('gender', $user->gender) === 'P')>Perempuan</option>
        </select>
      </div>

      <!-- Form untuk mengubah password -->
      <div class="mt-6">
        <h3 class="text-xl font-semibold mb-4">Ubah Password</h3>

        <div>
          <label>Password Baru</label>
          <input type="password" name="password" class="border p-2 w-full" placeholder="Masukkan password baru">
          @error('password')<div class="text-red-600">{{ $message }}</div>@enderror
        </div>

        <div>
          <label>Konfirmasi Password</label>
          <input type="password" name="password_confirmation" class="border p-2 w-full" placeholder="Konfirmasi password baru">
          @error('password_confirmation')<div class="text-red-600">{{ $message }}</div>@enderror
        </div>
      </div>

      <button class="bg-blue-600 text-white px-3 py-2 rounded">Simpan</button>
    </div>
  </form>
@endsection
