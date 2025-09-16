console.log("admin.js berhasil diload");
function openProductModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Produk';
    document.getElementById('productForm').action = '/admin/products/create';
    document.getElementById('productForm').reset();
    document.getElementById('productModal').classList.remove('hidden');
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.btnEdit').forEach(button => {
        console.log("ketemu tombol Edit:", button); // debug
        button.addEventListener('click', () => {
            console.log("Tombol Edit diklik", button.dataset);
    
            document.getElementById('modalTitle').textContent = 'Edit Produk';

            // normalize price
            if (button.dataset.price) {
                button.dataset.price = parseInt(button.dataset.price.replace(/[^0-9]/g, ''));
            }
    
            document.getElementById('productId').value = button.dataset.id;
            document.getElementById('productName').value = button.dataset.name;
            document.getElementById('productPrice').value = button.dataset.price ?? '';
            document.getElementById('productStock').value = button.dataset.stock ?? '';
            document.getElementById('productDescription').value = button.dataset.description ?? '';
    
            document.getElementById('productForm').action = '/admin/edit';
            document.getElementById('productModal').classList.remove('hidden');
        });
    });
})

function closeProductModal() {
    document.getElementById('productModal').classList.add('hidden');
}
