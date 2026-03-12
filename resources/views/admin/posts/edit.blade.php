@extends('layouts.app')

@section('content')

<h3>Edit Berita</h3>

<form action="{{ route('admin.posts.update',$post->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Judul</label>

        <input type="text" name="title" class="form-control"
            value="{{ $post->title }}">

    </div>

    <div class="mb-3">

        <label>Isi Berita</label>

        <textarea name="content" class="form-control">
        {{ $post->content }}
        </textarea>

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