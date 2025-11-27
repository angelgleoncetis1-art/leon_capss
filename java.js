// --- VARIABLES ---
let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

const contador = document.getElementById("contador-carrito");
const contenedorCarrito = document.getElementById("carrito-contenido");
const totalPrecio = document.getElementById("total-precio");

actualizarCarrito();

// --- AGREGAR PRODUCTO ---
document.querySelectorAll(".btn-add").forEach(btn => {
    btn.addEventListener("click", () => {
        const nombre = btn.dataset.nombre;
        const precio = Number(btn.dataset.precio);
        const img = btn.dataset.img;

        const producto = { nombre, precio, img };

        carrito.push(producto);
        guardarCarrito();
        actualizarCarrito();
    });
});

// --- GUARDAR EN LOCALSTORAGE ---
function guardarCarrito() {
    localStorage.setItem("carrito", JSON.stringify(carrito));
}

// --- ACTUALIZAR CARRITO ---
function actualizarCarrito() {
    if (!contenedorCarrito) return; // ← Importante para que funcione en otras páginas

    contenedorCarrito.innerHTML = "";
    let total = 0;

    carrito.forEach((prod, index) => {
        total += prod.precio;

        contenedorCarrito.innerHTML += `
            <div class="producto-carrito">
                <img src="${prod.img}" class="img-carrito">
                <p>${prod.nombre}</p>
                <p>$${prod.precio}</p>
                <button class="eliminar" data-index="${index}">X</button>
            </div>
        `;
    });

    totalPrecio.textContent = `$${total}`;
    contador.textContent = carrito.length;

    activarBotonesEliminar();
}

// --- ELIMINAR PRODUCTO ---
function activarBotonesEliminar() {
    document.querySelectorAll(".eliminar").forEach(btn => {
        btn.addEventListener("click", () => {
            const index = btn.dataset.index;
            carrito.splice(index, 1);
            guardarCarrito();
            actualizarCarrito();
        });
    });
}
