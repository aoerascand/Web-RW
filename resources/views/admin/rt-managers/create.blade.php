@extends('layouts.app')

@section('content')

<h3>Tambah RT</h3>

<form action="{{ route('admin.rt-managers.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Nomor RT</label>

        <input type="text" name="rt_number" class="form-control">

    </div>

    <div class="mb-3">

        <label>Nama</label>

        <input type="text" name="name" class="form-control">

    </div>
    <div>
        <label>Photo</label>

        <input type="file" name="photo" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection