@extends('admin.nav')
@section('content')
<div class="flex justify-end items-center mb-6">
    <a href="{{ route('admin.category.create') }}" class="bg-primary flex text-white px-4 py-2 rounded-lg hover:bg-dark transition-colors">
        <svg class="w-6 h-6 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
        </svg>
        Add Category
    </a>
</div>
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-primary">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                    ID
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Name
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Colour
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Preview
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Action
                </th>
            </tr>
        </thead>
        <tbody id="products-table" class="bg-white divide-y divide-gray-200">
            @foreach($categories as $category)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">
                        {{ $category->id }}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">
                        {{ $category->name }}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">
                        {{ $category->colour }}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="mx-auto">
                        <div id="category-preview"
                            data-colour="{{ $category->colour }}"
                            class="inline-block text-white text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $category->name }}
                        </div>
                    </div>
                </td>
                <!-- Category preview Error Fix -->
                <script>
                    const preview = document.getElementById('category-preview');
                    preview.style.backgroundColor = preview.dataset.colour;
                </script>
                <td class=" px-6 py-4 whitespace-nowrap items-center">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.category.edit', $category->id) }}" class="flex items-center p-2 bg-blue-500 rounded-lg hover:bg-blue-700 group">
                            <svg class="w-5 h-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M14 4.182A4.136 4.136 0 0 1 16.9 3c1.087 0 2.13.425 2.899 1.182A4.01 4.01 0 0 1 21 7.037c0 1.068-.43 2.092-1.194 2.849L18.5 11.214l-5.8-5.71 1.287-1.31.012-.012Zm-2.717 2.763L6.186 12.13l2.175 2.141 5.063-5.218-2.141-2.108Zm-6.25 6.886-1.98 5.849a.992.992 0 0 0 .245 1.026 1.03 1.03 0 0 0 1.043.242L10.282 19l-5.25-5.168Zm6.954 4.01 5.096-5.186-2.218-2.183-5.063 5.218 2.185 2.15Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <button data-id="{{ $category->id }}" data-route="/admin/category" onclick="openDeleteModal(this.dataset.id, this.dataset.route)" class="flex items-center p-2 bg-red-500 rounded-lg hover:bg-red-700 group">
                            <svg class="w-5 h-5 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M8.586 2.586A2 2 0 0 1 10 2h4a2 2 0 0 1 2 2v2h3a1 1 0 1 1 0 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a1 1 0 0 1 0-2h3V4a2 2 0 0 1 .586-1.414ZM10 6h4V4h-4v2Zm1 4a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Zm4 0a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Delete -->
<div class="hidden fixed inset-0 bg-black bg-opacity-50 z-50" id="modal-delete">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex flex-col items-center justify-center">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Delete Product</h2>
                <p class="text-gray-700 mb-4">Are you sure you want to delete this product?</p>
                <div class="flex space-x-4">
                    <form id="delete-form" action="" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600" id="delete-button">Delete</button>
                    </form>
                    <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600" id="cancel-delete">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection