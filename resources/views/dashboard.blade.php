@extends('layouts.app')

@section('content')

<h3 class="mb-4">📊 Dashboard</h3>

<div class="row">

    <div class="col-md-4">
        <div class="card shadow-sm border-success mb-3">
            <div class="card-body text-center">
                <h5>Total Crops</h5>
                <h1 class="text-success">{{ $totalCrops }}</h1>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-primary mb-3">
            <div class="card-body text-center">
                <h5>Fertilizer Logs</h5>
                <h1 class="text-primary">{{ $totalLogs }}</h1>
            </div>
        </div>
    </div>

</div>

@endsection
