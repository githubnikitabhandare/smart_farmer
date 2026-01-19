<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\FertilizerLog;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCrops = Crop::count();
        $totalLogs  = FertilizerLog::count();

        return view('dashboard', compact('totalCrops', 'totalLogs'));
    }
}
