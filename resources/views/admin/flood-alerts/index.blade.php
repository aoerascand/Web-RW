@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Data Siaga Banjir</h3>

    <a href="{{ route('admin.flood-alerts.create') }}" class="btn btn-primary mb-3">
        Tambah Siaga Banjir
    </a>

    <table class="table table-bordered">

        <tr>
            <th>No</th>
            <th>Status</th>
            <th>Description</th>
            <th>Aksi</th>
        </tr>

        @foreach($flood_alerts as $flood_alert)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $flood_alert->status }}</td>

            <td>{{ $flood_alert->description }}</td>

            <td>

                <a href="{{ route('admin.flood-alerts.edit',$flood_alert->id) }}" class="btn btn-warning">
                    Edit
                </a>

                <form action="{{ route('admin.flood-alerts.destroy',$flood_alert->id) }}" method="POST" style="display:inline">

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

    {{ $flood_alerts->links() }}

</div>

@endsection