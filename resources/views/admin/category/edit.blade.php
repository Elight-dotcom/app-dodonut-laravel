@extends('admin.nav')
@section('content')
<div>
    <h1 class="text-2xl font-bold mb-5">Edit category <span class="text-primary">"{{ $category->name }}"</span></h1>
    <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <!-- Name -->
        <div class="flex flex-col space-y-2">
            <label for="name" class="block text-sm font-medium text-black mb-2">Name</label>
            <input type="text" oninput="categoryPreviewUpdate()" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary @error('name') is-invalid @enderror" id="name-category" name="name" value="{{ old('name', $category->name) }}">
            @error('name')
            <div class="text-red-100">{{ $message }}</div>
            @enderror
        </div>

        <!-- Colour -->
        <div class="flex flex-col space-y-2">
            <label for="colour" class="block text-sm font-medium text-black mb-2">Colour</label>
            <input type="text" oninput="categoryPreviewUpdate()" placeholder="#FFFFFF" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary @error('price') is-invalid @enderror" id="colour-category" name="colour" value="{{ old('price', $category->colour) }} ">
            @error('colour')
            <div class="text-red-100">{{ $message }}</div>
            @enderror
        </div>

        <!-- Category preview -->
        <div class="mx-auto">
            <div id="category-preview"
                data-colour="{{ $category->colour }}"
                class="inline-block bg-primary text-white text-sm font-semibold px-3 py-1 rounded-full">
                {{ $category->name }}
            </div>
        </div>
        <!-- Fixed Colour -->
        <script>
            const preview = document.getElementById('category-preview');
            preview.style.backgroundColor = preview.dataset.colour;
        </script>

        <!-- Submit -->
        <div class="flex justify-start">
            <button type="submit" class="bg-primary hover:bg-primary/80 text-white px-4 py-2 rounded-md">Update</button>
        </div>
    </form>
</div>
@endsection