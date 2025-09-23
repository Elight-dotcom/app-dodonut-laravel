<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|max:30',
                'colour' => 'required|regex:/^(#)?([A-Fa-f0-9]{6})$/'
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'name.max' => 'Nama maksimal 30 karakter',
                'colour.required' => 'Warna wajib diisi',
                'colour.regex' => 'Format warna harus #RRGGBB'
            ]
        );

        if ($request->colour[0] !== '#') {
            $colourFormatted = '#' . strtoupper($request->colour);
        } else {
            $colourFormatted = strtoupper($request->colour);
        }

        $category = Category::create([
            'name' => $request->name,
            'colour' => $colourFormatted
        ]);

        return redirect()->route('admin.category');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::find($id);
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'name' => 'required|max:30',
                'colour' => 'required|regex:/^(#)?([A-Fa-f0-9]{6})$/'
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'name.max' => 'Nama maksimal 30 karakter',
                'colour.required' => 'Warna wajib diisi',
                'colour.regex' => 'Format warna harus #RRGGBB'
            ]
        );

        if ($request->colour[0] !== '#') {
            $colourFormatted = '#' . strtoupper($request->colour);
        } else {
            $colourFormatted = strtoupper($request->colour);
        }

        $category = Category::find($id);
        $category->update([
            'name' => $request->name,
            'colour' => $colourFormatted
        ]);

        return redirect()->route('admin.category');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);
        $category->delete();
        return redirect()->route('admin.category');
    }
}
