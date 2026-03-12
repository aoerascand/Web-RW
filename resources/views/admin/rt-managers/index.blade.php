@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Data RT</h3>

    <a href="{{ route('admin.rt-managers.create') }}" class="btn btn-primary mb-3">
        Tambah RT
    </a>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Nomor RT</th>
            <th>Nama</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        @foreach($rt_managers as $rt_manager)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $rt_manager->rt_number }}</td>

            <td>{{ $rt_manager->name }}</td>

            <td>
                @if($rt_manager->photo)
                    <img src="{{ asset('storage/' . $rt_manager->photo) }}" alt="{{ $rt_manager->name }}" width="100">
                @endif
            </td>

            <td>

                <a href="{{ route('admin.rt-managers.edit',$rt_manager->id) }}" class="btn btn-warning">
                    Edit
                </a>

                <form action="{{ route('admin.rt-managers.destroy',$rt_manager->id) }}" method="POST" style="display:inline">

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

    {{ $rt_managers->links() }}

</div>

@endsection