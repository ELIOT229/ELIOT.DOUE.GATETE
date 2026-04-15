// Form validation for all forms
document.addEventListener('DOMContentLoaded', function() {
    // Product Form Validation
    const productForm = document.getElementById('productForm');
    if (productForm) {
        productForm.addEventListener('submit', function(e) {
            let name = document.getElementById('name');
            let price = document.getElementById('price');
            let supplier = document.getElementById('supplier_id');
            
            if (!name.value.trim()) {
                alert('Product name is required!');
                e.preventDefault();
                return false;
            }
            
            if (!price.value || price.value <= 0) {
                alert('Please enter a valid price (greater than 0)!');
                e.preventDefault();
                return false;
            }
            
            if (!supplier.value) {
                alert('Please select a supplier!');
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Supplier Form Validation
    const supplierForm = document.getElementById('supplierForm');
    if (supplierForm) {
        supplierForm.addEventListener('submit', function(e) {
            let name = document.getElementById('name');
            let contact = document.getElementById('contact');
            
            if (!name.value.trim()) {
                alert('Supplier name is required!');
                e.preventDefault();
                return false;
            }
            
            if (!contact.value.trim()) {
                alert('Contact number is required!');
                e.preventDefault();
                return false;
            }
            
            // Validate phone number (basic)
            let phoneRegex = /^[0-9+\-\s()]+$/;
            if (!phoneRegex.test(contact.value)) {
                alert('Please enter a valid contact number!');
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Stock Form Validation
    const stockForm = document.getElementById('stockForm');
    if (stockForm) {
        stockForm.addEventListener('submit', function(e) {
            let product = document.getElementById('product_id');
            let quantity = document.getElementById('quantity');
            let date = document.getElementById('date');
            
            if (!product.value) {
                alert('Please select a product!');
                e.preventDefault();
                return false;
            }
            
            if (!quantity.value || quantity.value <= 0) {
                alert('Please enter a valid quantity (greater than 0)!');
                e.preventDefault();
                return false;
            }
            
            if (!date.value) {
                alert('Please select a date!');
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Sale Form Validation
    const saleForm = document.getElementById('saleForm');
    if (saleForm) {
        saleForm.addEventListener('submit', function(e) {
            let product = document.getElementById('product_id');
            let quantity = document.getElementById('quantity');
            let date = document.getElementById('date');
            
            if (!product.value) {
                alert('Please select a product!');
                e.preventDefault();
                return false;
            }
            
            if (!quantity.value || quantity.value <= 0) {
                alert('Please enter a valid quantity (greater than 0)!');
                e.preventDefault();
                return false;
            }
            
            if (!date.value) {
                alert('Please select a date!');
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Login Form Validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let username = document.getElementById('username');
            let password = document.getElementById('password');
            
            if (!username.value.trim()) {
                alert('Username is required!');
                e.preventDefault();
                return false;
            }
            
            if (!password.value.trim()) {
                alert('Password is required!');
                e.preventDefault();
                return false;
            }
        });
    }
});

// Close modal when clicking on X
document.addEventListener('DOMContentLoaded', function() {
    const closeButtons = document.querySelectorAll('.close');
    closeButtons.forEach(btn => {
        btn.onclick = function() {
            const modal = this.closest('.modal');
            if (modal) modal.style.display = 'none';
        }
    });
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }
});