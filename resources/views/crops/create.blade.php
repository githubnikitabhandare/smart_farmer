@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        Add New Crop 🌾
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('crops.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Crop Name</label>
                <input type="text" name="crop_name" class="form-control" placeholder="Eg: Tomato">
            </div>

            <button class="btn btn-success">Save Crop</button>
            <a href="{{ route('crops.index') }}" class="btn btn-secondary">Back</a>
        </form>

    </div>
</div>
@endsection
