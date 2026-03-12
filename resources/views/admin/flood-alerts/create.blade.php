@extends('layouts.app')

@section('content')

<h3>Tambah Siaga Banjir</h3>

<form action="{{ route('admin.flood-alerts.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label>Status</label>

        <input type="text" name="status" class="form-control">

    </div>

    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea name="description" class="form-control"></textarea>

    </div>

    <button class="btn btn-success">Simpan</button>

</form>

@endsection