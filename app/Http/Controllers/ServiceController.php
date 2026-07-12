<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Category;

class ServiceController extends Controller
{
    public function index()
    {
        $perPage = request()->get('per_page', 10);
        $services = Service::with('category')->paginate($perPage)->withQueryString();
        $categories = Category::all();
        return view('services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Service::create([
            'category_id'  => $request->category_id,
            'service_name' => $request->service_name,
            'description'  => $request->description,
            'availability' => $request->availability,
            'price'        => $request->price,
        ]);
        return redirect()->route('services.index')->with('success', 'Successfully created service.');
    }

    public function show(string $id)
    {
    }

    public function edit(string $id)
    {
    }

    public function update(Request $request, string $id)
    {
    }

    public function destroy(string $id)
    {
    }

    public function getEditFormB(Request $request)
    {
        $data = Service::with('category')->find($request->id);
        $categories = Category::all();
        return response()->json([
            'status' => 'oke',
            'msg' => view('services.getEditFormB', compact('data', 'categories'))->render()
        ], 200);
    }

    public function saveDataUpdate(Request $request)
    {
        $data = Service::find($request->id);
        $data->service_name = $request->service_name;
        $data->description  = $request->description;
        $data->availability = $request->availability;
        $data->price        = $request->price;
        $data->category_id  = $request->category_id;
        $data->save();
        return response()->json(['status' => 'oke', 'msg' => 'service updated'], 200);
    }

    public function deleteData(Request $request)
    {
        $data = Service::find($request->id);
        $data->delete();
        return response()->json(['status' => 'oke', 'msg' => 'service deleted'], 200);
    }
}