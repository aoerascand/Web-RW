@extends('layouts.admin')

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

    <button class="btn btn-success">Update</button>

</form>

@endsection