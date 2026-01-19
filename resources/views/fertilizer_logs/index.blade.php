@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between mb-3">
    <h3>🌿 Fertilizer Logs</h3>
    <a href="{{ route('fertilizer.create') }}" class="btn btn-success">+ Add Log</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-success">
        <tr>
            <th>#</th>
            <th>Crop</th>
            <th>Fertilizer</th>
            <th>Purpose</th>
            <th>Quantity</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $log->crop->crop_name }}</td>
            <td>{{ $log->fertilizer_name }}</td>
            <td>{{ $log->purpose }}</td>
            <td>{{ $log->quantity }}</td>
            <td>{{ $log->applied_date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
