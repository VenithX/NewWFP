<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $allCategories = Category::with('services')->paginate($perPage)->withQueryString();
        return view('categories.index', compact('allCategories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = new Category();
        $data->category_name = $request->get('name');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = strtolower(str_replace(' ', '_', $request->name)) . '.' . $file->extension();
            $path = $file->storeAs('img/categories', $filename, 'public');
            $data->image = $path;
        }

        $data->save();

        return redirect()->route('categories.index')->with('success', 'Successfully created data.');
    }

    public function show(string $id)
    {
    }

    public function edit(string $id)
    {
    }

    public function update(Request $request, Category $category)
    {
        $category->category_name = $request->name;

        if ($request->hasFile('image')) {
            if ($category->image) {
                $path = storage_path('app/public/' . $category->image);
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $file = $request->file('image');
            $filename = strtolower(str_replace(' ', '_', $request->name)) . '.' . $file->extension();
            $category->image = $file->storeAs('img/categories', $filename, 'public');
        }

        $category->save();

        return redirect()->route('categories.index')->with('success', 'Successfully updated data.');
    }

    public function destroy(Category $category)
    {
        try {
            if ($category->image) {
                $path = storage_path('app/public/' . $category->image);
                if (file_exists($path)) unlink($path);
            }
            $category->delete();
            return redirect()->route('categories.index')->with('success', 'Successfully deleted.');
        } catch (\PDOException $ex) {
            return redirect()->route('categories.index')->with('status', 'Make sure no related data.');
        }
    }

    public function getEditForm(Request $request)
    {
        $category = Category::find($request->id);
        return response()->json([
            'status' => 'oke',
            'msg' => view('categories.getEditForm', compact('category'))->render()
        ], 200);
    }

    public function deleteData(Request $request)
    {
        $data = Category::find($request->id);
        $data->delete();
        return response()->json(['status' => 'oke', 'msg' => 'category data is removed!'], 200);
    }

    public function showExpensiveService()
    {
        $categories = Category::with('services')->get();

        $result = [];

        foreach ($categories as $category) {
            $mostExpensiveService = $category->services()
                ->orderBy('price', 'desc')
                ->first();

            $result[] = [
                'category_id' => $category->id,
                'category_name' => $category->category_name,
                'service_name' => $mostExpensiveService ? $mostExpensiveService->service_name : '-',
                'price' => $mostExpensiveService ? $mostExpensiveService->price : null,
                'description' => $mostExpensiveService ? $mostExpensiveService->description : '-',
                'availability' => $mostExpensiveService ? $mostExpensiveService->availability : '-',
            ];
        }

        return view('categories.expensiveservice', ['categories' => $result]);
    }

    public function showInfo()
    {
        $categories = Category::withCount('services')->get();

        $maxServices = $categories->max('services_count');

        if (!$maxServices || $maxServices == 0) {
            return response()->json([
                'status' => 'warning',
                'msg' => '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Tidak ada data!</strong> Belum ada kategori yang memiliki layanan.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>'
            ]);
        }

        $topCategories = $categories->filter(function ($category) use ($maxServices) {
            return $category->services_count == $maxServices;
        });

        $categoryNames = $topCategories->pluck('category_name')->implode(', ');

        if ($topCategories->count() == 1) {
            $msg = '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-trophy me-2"></i>
            <strong>Kategori dengan Layanan Terbanyak:</strong> ' .
                $categoryNames .
                ' (' . $maxServices . ' layanan).
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
        }
        else {
            $msg = '<div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-share-alt me-2"></i>
            <strong>' . $topCategories->count() . ' Kategori dengan Layanan Terbanyak:</strong><br>
            ' . $categoryNames . '<br>
            <small>Masing-masing memiliki ' . $maxServices . ' layanan.</small>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
        }

        return response()->json([
            'status' => 'success',
            'msg' => $msg
        ]);
    }

    public function showListServices()
    {
        $category = Category::find($_POST['idcat']);
        $name = $category->category_name;
        $data = $category->services;
        return response()->json(array(
            'status' => 'oke',
            'title' => $name . ' Service List',
            'body' => view('categories.showListServices', compact('name', 'data'))->render()
        ), 200);
    }
}