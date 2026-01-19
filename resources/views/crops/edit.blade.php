@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        Edit Crop
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('crops.update', $crop->id) }}">
            @csrf

            <div class="mb-3">
                <label>Crop Name</label>
                <input type="text" name="crop_name" class="form-control" value="{{ $crop->crop_name }}">
            </div>

            <button class="btn btn-warning">Update</button>
            <a href="{{ route('crops.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>
@endsection
