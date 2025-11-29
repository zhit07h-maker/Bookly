/**
 * Product Management Module
 * Handles all product-related CRUD operations
 */

class ProductManager {
    constructor() {
        this.products = JSON.parse(localStorage.getItem('products')) || [];
        this.editProductIndex = null;
        this.productForm = null;
        this.productTableBody = null;
        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setupElements());
        } else {
            this.setupElements();
        }
    }

    setupElements() {
        this.productForm = document.getElementById('productForm');
        this.productTableBody = document.getElementById('productTableBody');
        
        if (this.productForm) {
            this.setupEventListeners();
            this.renderProducts();
        }
    }

    setupEventListeners() {
        this.productForm.addEventListener('submit', (e) => this.handleProductSubmit(e));
    }

    handleProductSubmit(e) {
        e.preventDefault();

        const name = document.getElementById('productName').value.trim();
        const price = parseFloat(document.getElementById('productPrice').value);
        const desc = document.getElementById('productDesc').value.trim();
        const imageFile = document.getElementById('productImage').files[0];

        // Basic validation
        if (!name || !desc) {
            this.showAlert('Please fill in all fields', 'warning');
            return;
        }

        if (isNaN(price) || price <= 0) {
            this.showAlert('Please enter a valid price', 'warning');
            return;
        }

        // Check for duplicate product name (only when adding new product)
        if (this.editProductIndex === null && this.products.some(product => product.name.toLowerCase() === name.toLowerCase())) {
            this.showAlert('Product name already exists', 'danger');
            return;
        }

        // Handle image processing
        if (imageFile) {
            this.processImageAndSaveProduct(name, price, desc, imageFile);
        } else {
            // Save product without new image
            const productData = {
                name,
                price: price.toFixed(2),
                desc,
                image: this.editProductIndex !== null ? this.products[this.editProductIndex].image : null
            };
            this.saveProduct(productData);
        }
    }

    processImageAndSaveProduct(name, price, desc, imageFile) {
        // Validate image file
        if (!this.validateImageFile(imageFile)) {
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            const productData = {
                name,
                price: price.toFixed(2),
                desc,
                image: e.target.result
            };
            this.saveProduct(productData);
        };
        reader.readAsDataURL(imageFile);
    }

    validateImageFile(file) {
        // Check file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            this.showAlert('Please select a valid image file (JPG, PNG, GIF)', 'warning');
            return false;
        }

        // Check file size (5MB limit)
        const maxSize = 5 * 1024 * 1024; // 5MB in bytes
        if (file.size > maxSize) {
            this.showAlert('Image file size must be less than 5MB', 'warning');
            return false;
        }

        return true;
    }

    saveProduct(productData) {
        if (this.editProductIndex === null) {
            // Add new product
            this.products.push(productData);
            this.showAlert('Product added successfully', 'success');
        } else {
            // Update existing product
            this.products[this.editProductIndex] = productData;
            this.editProductIndex = null;
            this.showAlert('Product updated successfully', 'success');
        }

        this.saveProducts();
        this.productForm.reset();
        this.clearImagePreview();
        this.renderProducts();
        this.resetForm();
    }

    renderProducts() {
        if (!this.productTableBody) return;

        this.productTableBody.innerHTML = '';
        
        if (this.products.length === 0) {
            this.productTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted">No products found</td>
                </tr>
            `;
            return;
        }

        this.products.forEach((product, index) => {
            const row = document.createElement('tr');
            const imageCell = this.createImageCell(product.image, product.name);

            row.innerHTML = `
                <td>${index + 1}</td>
                <td class="product-image-cell">${imageCell}</td>
                <td>${this.escapeHtml(product.name)}</td>
                <td>₹${parseFloat(product.price).toFixed(2)}</td>
                <td>${this.escapeHtml(product.desc)}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="productManager.editProduct(${index})" title="Edit Product">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="productManager.deleteProduct(${index})" title="Delete Product">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </td>
            `;
            this.productTableBody.appendChild(row);
        });
    }

    editProduct(index) {
        if (index < 0 || index >= this.products.length) return;

        const product = this.products[index];
        document.getElementById('productName').value = product.name;
        document.getElementById('productPrice').value = product.price;
        document.getElementById('productDesc').value = product.desc;
        this.editProductIndex = index;

        // Show existing image in preview
        if (product.image) {
            this.showImagePreview(product.image);
        } else {
            this.clearImagePreview();
        }

        // Update form button text
        const submitBtn = this.productForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Update Product';
            submitBtn.classList.remove('btn-success');
            submitBtn.classList.add('btn-warning');
        }

        // Scroll to form
        this.productForm.scrollIntoView({ behavior: 'smooth' });
    }

    deleteProduct(index) {
        if (index < 0 || index >= this.products.length) return;

        const product = this.products[index];
        if (confirm(`Are you sure you want to delete product "${product.name}"?`)) {
            this.products.splice(index, 1);
            this.saveProducts();
            this.renderProducts();
            this.showAlert('Product deleted successfully', 'success');
        }
    }

    saveProducts() {
        localStorage.setItem('products', JSON.stringify(this.products));
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    showAlert(message, type = 'info') {
        // Create alert element
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert at the top of the product section
        const productSection = document.getElementById('product-section');
        if (productSection) {
            productSection.insertBefore(alertDiv, productSection.firstChild);
            
            // Auto-remove after 3 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
        }
    }

    resetForm() {
        if (this.productForm) {
            this.editProductIndex = null;
            this.clearImagePreview();

            // Reset button text
            const submitBtn = this.productForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-plus-circle"></i> Add Product';
                submitBtn.classList.remove('btn-warning');
                submitBtn.classList.add('btn-success');
            }
        }
    }

    createImageCell(imageData, altText) {
        if (imageData) {
            return `<img src="${imageData}" alt="${this.escapeHtml(altText)}" class="product-image-thumbnail" onclick="showImageModal('${imageData}', '${this.escapeHtml(altText)}')">`;
        } else {
            return '<div class="no-product-image"><i class="bi bi-image"></i></div>';
        }
    }

    showImagePreview(imageData) {
        const previewContainer = document.getElementById('imagePreview');
        if (previewContainer && imageData) {
            previewContainer.innerHTML = `<img src="${imageData}" alt="Product Preview">`;
            previewContainer.classList.add('has-image');
        }
    }

    clearImagePreview() {
        const previewContainer = document.getElementById('imagePreview');
        const imageInput = document.getElementById('productImage');

        if (previewContainer) {
            previewContainer.innerHTML = `
                <div class="no-image-placeholder">
                    <i class="bi bi-image"></i>
                    <p>No image selected</p>
                </div>
            `;
            previewContainer.classList.remove('has-image');
        }

        if (imageInput) {
            imageInput.value = '';
        }
    }

    getProducts() {
        return [...this.products]; // Return copy to prevent external modification
    }

    getProductCount() {
        return this.products.length;
    }

    getTotalValue() {
        return this.products.reduce((total, product) => total + parseFloat(product.price), 0);
    }

    searchProducts(query) {
        const searchTerm = query.toLowerCase();
        return this.products.filter(product => 
            product.name.toLowerCase().includes(searchTerm) ||
            product.desc.toLowerCase().includes(searchTerm)
        );
    }
}

// Global functions for backward compatibility
function editProduct(index) {
    if (window.productManager) {
        window.productManager.editProduct(index);
    }
}

function deleteProduct(index) {
    if (window.productManager) {
        window.productManager.deleteProduct(index);
    }
}
