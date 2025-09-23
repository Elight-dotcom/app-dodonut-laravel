<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Product[] $products */
        $products = Product::all();

        return view('admin.product.index', compact('products'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate Data
        $request->validate(
            [
                'name' => 'required|max:30',
                'description' => 'required|max:255',
                'price' => 'nullable|min:0',
                'stock' => 'nullable|min:0',
                'image' => 'required|mimes:jpg,png,jpeg,gif,svg'
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'name.max' => 'Nama maksimal 30 karakter',
                'description.required' => 'Deskripsi wajib diisi',
                'description.max' => 'Deskripsi maksimal 255 karakter',
                'price.min' => 'Harga minimal 0',
                'stock.min' => 'Stok minimal 0',
                'image.required' => 'Gambar wajib diisi',
                'image.mimes' => 'Format gambar harus jpg, png, jpeg, gif, svg'
            ]
        );

        // Turn image into public
        $fileName = 'photo-' . uniqId() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $fileName);

        // Create Product
        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $fileName
        ]);

        return redirect()->route('admin.product');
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
        $product = Product::find($id);
        return view('admin.product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validate Data
        $request->validate(
            [
                'name' => 'required|max:30',
                'description' => 'required|max:255',
                'price' => 'nullable|min:0',
                'stock' => 'nullable|min:0',
                'image' => 'nullable|mimes:jpg,png,jpeg,gif,svg'
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'name.max' => 'Nama maksimal 30 karakter',
                'description.required' => 'Deskripsi wajib diisi',
                'description.max' => 'Deskripsi maksimal 255 karakter',
                'price.min' => 'Harga minimal 0',
                'stock.min' => 'Stok minimal 0',
                'image.mimes' => 'Format gambar harus jpg, png, jpeg, gif, svg'
            ]
        );

        $product = Product::find($id);
        // Turn image into public
        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('images/' . $product->image))) {
                unlink(public_path('images/' . $product->image));
            }
            $fileName = 'photo-' . uniqId() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $fileName);
        } else {
            $fileName = $product->image;
        }

        // Update Product
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $fileName
        ]);

        return redirect()->route('admin.product');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if ($product->image && file_exists(public_path('images/' . $product->image))) {
            unlink(public_path('images/' . $product->image));
        }
        $product->delete();
        return redirect()->route('admin.product');
    }
}
