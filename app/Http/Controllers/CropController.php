<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Crop;

class CropController extends Controller
{
  public function index()
  {
    $crops = Crop::latest()->get();
    return view('crops.index', compact('crops'));
  }

  public function create()
  {
    return view('crops.create');
  }

  public function store(Request $request)
  {
    $request->validate([
      'crop_name' => 'required'
    ]);

    Crop::create($request->all());

    return redirect()->route('crops.index')
      ->with('success', 'Crop added successfully 🌾');
  }

  public function edit($id)
  {
    $crop = Crop::findOrFail($id);
    return view('crops.edit', compact('crop'));
  }

  public function update(Request $request, $id)
  {
    $request->validate([
      'crop_name' => 'required'
    ]);

    Crop::where('id', $id)->update([
      'crop_name' => $request->crop_name
    ]);

    return redirect()->route('crops.index')->with('success', 'Crop updated successfully');
  }

  public function delete($id)
  {
    Crop::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Crop deleted successfully');
  }
}
