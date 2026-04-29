    const container = document.querySelector('#lista-productos');
    if(container) {
        fetch('index.php?rest_route=/wp/v2/productos')
    .then(res => res.json())
    .then(productos => {
        container.innerHTML = '';
        productos.forEach(p => {
            const desc = p.acf_fields?.descripcion_ || 'Sin descripción';
            container.innerHTML += `
                <div class="producto-card">
                    <h3>${p.title.rendered}</h3>
                    <p>${desc}</p>
                </div>
            `;
        });
    })
    .catch(err => {
        console.error("Hubo un problema con el fetch:", err);
        container.innerHTML = `<p style="color:red;">Error al cargar productos: ${err.message}</p>`;
    });
}