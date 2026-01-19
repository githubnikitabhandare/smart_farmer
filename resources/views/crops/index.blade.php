@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between mb-3">
  <h3>🌱 Crops List</h3>
  <a href="{{ route('crops.create') }}" class="btn btn-success">+ Add Crop</a>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-success">
    <tr>
      <th>#</th>
      <th>Crop Name</th>
      <th>Created</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($crops as $crop)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $crop->crop_name }}</td>
      <td>{{ $crop->created_at->format('d M Y') }}</td>
      <td>
        <a href="{{ route('crops.edit', $crop->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <a href="{{ route('crops.delete', $crop->id) }}"
          onclick="return confirm('Delete this crop?')"
          class="btn btn-sm btn-danger">Delete</a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@endsection