@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">Edit Fertilizer Log</div>

    <div class="card-body">
        <form method="POST" action="{{ route('fertilizer.update', $log->id) }}">
            @csrf

            <select name="crop_id" class="form-select mb-3">
                @foreach($crops as $crop)
                    <option value="{{ $crop->id }}" 
                        {{ $crop->id == $log->crop_id ? 'selected' : '' }}>
                        {{ $crop->crop_name }}
                    </option>
                @endforeach
            </select>

            <input type="text" name="fertilizer_name" class="form-control mb-2" value="{{ $log->fertilizer_name }}">
            <input type="text" name="purpose" class="form-control mb-2" value="{{ $log->purpose }}">
            <input type="text" name="quantity" class="form-control mb-2" value="{{ $log->quantity }}">
            <input type="date" name="applied_date" class="form-control mb-2" value="{{ $log->applied_date }}">

            <button class="btn btn-warning">Update</button>
        </form>
    </div>
</div>
@endsection
