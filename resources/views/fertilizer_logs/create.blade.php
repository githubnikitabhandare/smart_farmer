@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        Daily Fertilizer Log 🌿
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('fertilizer.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Crop</label>
                <select name="crop_id" class="form-select">
                    <option value="">Select Crop</option>
                    @foreach($crops as $crop)
                        <option value="{{ $crop->id }}">{{ $crop->crop_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Fertilizer Name</label>
                <input type="text" name="fertilizer_name" class="form-control" placeholder="Urea / DAP">
            </div>

            <div class="mb-3">
                <label class="form-label">Purpose</label>
                <input type="text" name="purpose" class="form-control" placeholder="Growth / Flowering">
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="text" name="quantity" class="form-control" placeholder="10 kg">
            </div>

            <div class="mb-3">
                <label class="form-label">Applied Date</label>
                <input type="date" name="applied_date" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

            <button class="btn btn-success">Save Log</button>
            <a href="{{ route('fertilizer.index') }}" class="btn btn-secondary">Back</a>

        </form>

    </div>
</div>
@endsection
