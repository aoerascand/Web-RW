@extends('layouts.admin')

@section('content')

<h3>Tambah Berita</h3>

<form action="{{ route('admin.posts.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Judul</label>

        <input type="text" name="title" class="form-control">

    </div>

    <div class="mb-3">

        <label>Isi Berita</label>

        <textarea name="content" class="form-control"></textarea>

    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection