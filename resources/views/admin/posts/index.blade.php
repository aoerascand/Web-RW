@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Data Berita</h3>

    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary mb-3">
        Tambah Berita
    </a>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        @foreach($posts as $post)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $post->title }}</td>

            <td>
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" width="100">
                @endif
            </td>

            <td>

                <a href="{{ route('admin.posts.edit',$post->id) }}" class="btn btn-warning">
                    Edit
                </a>

                <form action="{{ route('admin.posts.destroy',$post->id) }}" method="POST" style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </table>

    {{ $posts->links() }}

</div>

@endsection