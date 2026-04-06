// Función para ir a una sección suavemente
function scrollASection(id) {
    const elemento = document.getElementById(id);
    elemento.scrollIntoView({ behavior: 'smooth' });
}

// Simular una acción al hacer clic en un producto
function mostrarAlerta(nombreProducto) {
    alert("¡Excelente elección! Agregaste " + nombreProducto + " a tu carrito de SNACK-A-ZO.");
}

// Efecto de aparición al bajar la página (opcional)
window.addEventListener('scroll', function() {
    let nav = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        nav.style.padding = "5px 0";
        nav.style.background = "rgba(255, 255, 255, 0.95)";
    } else {
        nav.style.padding = "10px 0";
        nav.style.background = "white";
    }
});