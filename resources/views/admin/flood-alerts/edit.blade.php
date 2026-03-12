@extends('layouts.app')

@section('content')

<h3>Edit Siaga Banjir</h3>

<form action="{{ route('admin.flood-alerts.update',$flood_alert->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Status</label>

        <input type="text" name="status" class="form-control"
            value="{{ $flood_alert->status }}">

    </div>

    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea name="description" class="form-control">
        {{ $flood_alert->description }}
        </textarea>

    </div>
    <button class="btn btn-success">Update</button>

</form>

@endsection