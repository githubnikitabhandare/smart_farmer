<!DOCTYPE html>
<html>
<head>
    <title>Smart Farmer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->
    <div class="bg-success text-white p-3" style="width:220px; min-height:100vh;">
        <h4 class="mb-4">🌱 Smart Farmer</h4>

        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="{{ route('dashboard') }}" class="nav-link text-white">📊 Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('crops.index') }}" class="nav-link text-white">🌾 Crops</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('fertilizer.index') }}" class="nav-link text-white">🧪 Fertilizer Logs</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-fill p-4 bg-light">
        @yield('content')
    </div>

</div>

</body>
</html>
