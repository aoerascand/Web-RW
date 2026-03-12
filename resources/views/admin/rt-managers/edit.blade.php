@extends('layouts.app')

@section('content')

<h3>Edit RT</h3>

<form action="{{ route('admin.rt-managers.update',$rt_manager->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nomor RT</label>

        <input type="text" name="rt_number" class="form-control"
            value="{{ $rt_manager->rt_number }}">

    </div>

    <div class="mb-3">

        <label>Nama</label>

        <input type="text" name="name" class="form-control"
            value="{{ $rt_manager->name }}">

    </div>

    <div>
        <label>Photo</label>

        <input type="file" name="photo" class="form-control">

        @if($rt_manager->photo)
            <img src="{{ asset('storage/' . $rt_manager->photo) }}" alt="{{ $rt_manager->name }}" width="100" class="mt-2">
        @endif
    </div>

    <button class="btn btn-success">Update</button>


    </div>

    <div>
        <label>Gambar</label>

        <input type="file" name="image" class="form-control">

        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="100" class="mt-2">
        @endif
    </div>

    <button class="btn btn-success">Update</button>

</form>

@endsection