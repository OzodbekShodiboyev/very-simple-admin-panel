<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(){
        $brands = Brand::all();
        return view('brand.index', compact('brands'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('brands', 'public');
        }

        Brand::create([
            'name'  => $request->name,
            'image' => $path,
        ]);

        return redirect()->back()->with('success', 'Brand added successfully!');
    }
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $brand->image;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('brands', 'public');
        }

        $brand->update([
            'name'  => $request->name,
            'image' => $path,
        ]);

        return redirect()->back()->with('success', 'Brand updated successfully!');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->image && file_exists(storage_path('app/public/'.$brand->image))) {
            unlink(storage_path('app/public/'.$brand->image));
        }
        $brand->delete();
        return redirect()->back()->with('success', 'Brand deleted successfully!');
    }
}
