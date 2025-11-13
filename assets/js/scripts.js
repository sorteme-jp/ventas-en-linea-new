// Validación de formulario de login y productos
document.addEventListener('DOMContentLoaded', () => {

    // Validación formulario login
    const loginForm = document.querySelector('form[action=""]');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            const username = loginForm.username.value.trim();
            const password = loginForm.password.value.trim();
            if(username.length < 3) {
                alert('El usuario debe tener al menos 3 caracteres.');
                e.preventDefault();
            }
            if(password.length < 4) {
                alert('La contraseña debe tener al menos 4 caracteres.');
                e.preventDefault();
            }
        });
    }

    // Validación formulario agregar producto
    const productForm = document.querySelector('form[action=""]');
    if(productForm && productForm.querySelector('input[name="price"]')) {
        productForm.addEventListener('submit', (e) => {
            const name = productForm.name.value.trim();
            const price = parseFloat(productForm.price.value);
            if(name === '') {
                alert('El nombre del producto es obligatorio.');
                e.preventDefault();
            }
            if(isNaN(price) || price <= 0) {
                alert('Ingrese un precio válido mayor a 0.');
                e.preventDefault();
            }
        });
    }

});
