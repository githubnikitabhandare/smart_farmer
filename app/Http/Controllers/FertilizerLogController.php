<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\FertilizerLog;
use Illuminate\Http\Request;

class FertilizerLogController extends Controller
{
  public function index()
  {
    $logs = FertilizerLog::with('crop')->latest()->get();
    return view('fertilizer_logs.index', compact('logs'));
  }

  public function create()
  {
    $crops = Crop::all();
    return view('fertilizer_logs.create', compact('crops'));
  }

  public function store(Request $request)
  {
    $request->validate([
      'crop_id' => 'required',
      'fertilizer_name' => 'required',
      'purpose' => 'required',
      'quantity' => 'required',
      'applied_date' => 'required'
    ]);

    FertilizerLog::create($request->all());

    return redirect()->route('fertilizer.index')
      ->with('success', 'Daily fertilizer log added 🌱');
  }

  public function edit($id)
  {
    $log = FertilizerLog::findOrFail($id);
    $crops = Crop::all();
    return view('fertilizer_logs.edit', compact('log', 'crops'));
  }

  public function update(Request $request, $id)
  {
    FertilizerLog::where('id', $id)->update($request->except('_token'));
    return redirect()->route('fertilizer.index')->with('success', 'Log updated');
  }

  public function delete($id)
  {
    FertilizerLog::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Log deleted');
  }
}
