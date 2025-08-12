@extends('layouts.app')

@section('content')
    <h1>Edit Ekstrakurikuler</h1>
    <form action="{{ route('extracurriculars.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Ekstrakurikuler</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
        </div>

        <div class="form-group">
            <label for="pic_name">Penanggung Jawab</label>
            <input type="text" name="pic_name" class="form-control" value="{{ old('pic_name', $item->pic_name) }}" required>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" class="form-control">
                <option value="aktif" @selected($item->status == 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($item->status == 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection
