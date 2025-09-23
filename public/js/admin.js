console.log("admin.js berhasil diload");

function handleFileUpload(input) {
    const previewContainer = document.getElementById('thumbnail-preview');
    const thumbnailInners = document.querySelectorAll('.thumbnail-inner');

    if (input.files) {
        const file = input.files[0];

        if (!file.type.startsWith('image/')) {
            previewContainer.innerHTML = `<p class="text-red-500 text-sm">File bukan gambar yang valid.</p>`;
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.alt = "Preview Thumbnail";
            img.className = "mt-4 rounded-lg max-h-64 border-2 border-white shadow-md";
            img.width = 300;
            img.height = 300;
            previewContainer.innerHTML = '';
            previewContainer.appendChild(img);
        };

        reader.readAsDataURL(file);

        // Sembunyikan semua .thumbnail-inner
        thumbnailInners.forEach(el => el.classList.add('hidden'));
    } else {
        previewContainer.innerHTML = '';
        thumbnailInners.forEach(el => el.classList.remove('hidden'));
    }
}

// Category Management
function categoryPreviewUpdate() {
    const nameInput = document.getElementById('name-category');
    const colourInput = document.getElementById('colour-category');
    const preview = document.getElementById('category-preview');
    const name = nameInput.value.trim() || 'Kategori';
    const colour = colourInput.value.trim().replace('#', '') || '4682A9';

    preview.textContent = name;
    preview.style.backgroundColor = '#' + colour;
}

function openDeleteModal(id, route) {
    const modal = document.getElementById('modal-delete');
    const form = document.getElementById('delete-form');
    
    // Update action sesuai productId
    form.action = route + '/' + id;
    
    modal.classList.remove('hidden');
}

function closeDeleteModal() {
    const modal = document.getElementById('modal-delete');
    modal.classList.add('hidden');
}