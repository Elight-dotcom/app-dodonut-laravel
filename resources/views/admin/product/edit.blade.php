@extends('admin.nav')
@section('content')
<div>
    <h1 class="text-2xl font-bold mb-5">Edit Product <span class="text-primary">"{{ $product->name }}"</span></h1>
    <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <!-- Name -->
        <div class="flex flex-col space-y-2">
            <label for="name" class="block text-sm font-medium text-black mb-2">Name</label>
            <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}">
            @error('name')
            <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div class="flex flex-col space-y-2">
            <label for="description" class="block text-sm font-medium text-black mb-2">Description</label>
            <textarea
                name="description"
                id="productDescription"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary">{{ old('description', $product->description) }}</textarea>
            @error('description')
            <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <!-- price -->
        <div class="flex flex-col space-y-2">
            <label for="price" class="block text-sm font-medium text-black mb-2">Price</label>
            <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}">
            @error('price')
            <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <!-- stock -->
        <div class="flex flex-col space-y-2">
            <label for="stock" class="block text-sm font-medium text-black mb-2">Stock</label>
            <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', $product->stock) }}">
            @error('stock')
            <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <!-- Image -->
        <div>
            <label for="image" class="block text-sm font-medium text-black mb-2">Image</label>
            <div class="relative">
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg, .jpeg, .png, .gif, .svg"
                    class="hidden"
                    onchange="handleFileUpload(this)"
                    value="{{ old('image', $product->image) }}" />
                <label
                    for="image"
                    class="bg-white w-full border-2 border-dotted border-gray-300 hover:scale-[1.02] rounded-lg p-6 cursor-pointer transition-all flex flex-col items-center justify-center text-center">
                    @empty($product->image)
                    <i class="thumbnail-inner fas fa-cloud-upload-alt text-3xl mb-2 text-black/60"></i>
                    <span class="thumbnail-inner text-black/80 font-medium">Klik untuk upload file</span>
                    <span class="thumbnail-inner text-black/60 text-sm mt-1">Thumbnail untuk issue</span>
                    <span class="thumbnail-inner text-black/50 text-xs mt-2">Max 10MB per file - jpg, jpeg</span>
                    <div id="thumbnail-preview" class="mt-4"></div>
                    @else
                    <div id="thumbnail-preview" class="mt-4">
                        <img src="{{url('images')}}/{{$product->image}}" alt="Product Image" width="300" height="300" class="mt-4 rounded-lg max-h-64 border-2 border-white shadow-md">
                    </div>
                    @endempty
                </label>
            </div>
            @error('image')
            <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit -->
        <div class="flex justify-start">
            <button type="submit" class="bg-primary hover:bg-primary/80 text-white px-4 py-2 rounded-md">Update</button>
        </div>
    </form>
</div>
@endsection