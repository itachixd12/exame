const contenedorMascotas = document.getElementById("mascotas-contenedor");
const formMascota = document.getElementById("form-mascota");

// Cargar mascotas del usuario
async function cargarMascotas() {
    try {
        const token = localStorage.getItem('authToken');
        if (!token) {
            window.location.href = 'login.html';
            return;
        }

        const respuesta = await fetch("http://127.0.0.1:8000/api/mascotas", {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });

        if (!respuesta.ok) {
            throw new Error("Error al cargar mascotas");
        }

        const mascotas = await respuesta.json();
        mostrarMascotas(mascotas);
    } catch (error) {
        console.error("Error al cargar mascotas: ", error);
        contenedorMascotas.innerHTML = "<p class='text-red-400 text-center col-span-full'>Error al cargar mascotas</p>";
    }
}

// Mostrar mascotas en tarjetas
function mostrarMascotas(mascotas) {
    contenedorMascotas.innerHTML = "";
    
    if (mascotas.length === 0) {
        contenedorMascotas.innerHTML = `
            <div class="col-span-full text-center py-12">
                <p class="text-slate-400 text-xl mb-4">No tienes mascotas registradas aún</p>
                <button onclick="abrirModalMascota()" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700">
                    Agregar tu primera mascota
                </button>
            </div>
        `;
    } else {
        mascotas.forEach((mascota) => {
            const mascotaDiv = document.createElement("div");
            mascotaDiv.className = "bg-slate-900/80 border border-emerald-600 rounded-lg shadow-lg p-6 hover:shadow-emerald-500/50 transition";
            mascotaDiv.innerHTML = `
                <div class="text-center mb-4">
                    ${mascota.foto ? `<img src="${mascota.foto}" alt="${mascota.nombre}" class="w-32 h-32 object-cover rounded-full mx-auto border-4 border-emerald-600">` : `<div class="w-32 h-32 bg-slate-800 rounded-full mx-auto flex items-center justify-center text-4xl border-4 border-emerald-600">🐾</div>`}
                </div>
                <h3 class="text-2xl font-bold text-emerald-300 mb-2 text-center">${mascota.nombre}</h3>
                <div class="space-y-1 text-slate-300 mb-4">
                    <p><span class="font-semibold text-emerald-400">Especie:</span> ${mascota.especie}</p>
                    <p><span class="font-semibold text-emerald-400">Raza:</span> ${mascota.raza}</p>
                    <p><span class="font-semibold text-emerald-400">Edad:</span> ${mascota.edad} años</p>
                    ${mascota.peso ? `<p><span class="font-semibold text-emerald-400">Peso:</span> ${mascota.peso} kg</p>` : ''}
                </div>
                ${mascota.notas ? `<p class="text-slate-400 text-sm mb-4 italic">${mascota.notas}</p>` : ''}
                <div class="flex gap-2">
                    <a href="historial.html?mascota=${mascota.id}" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded text-center hover:bg-blue-700 transition font-semibold text-sm">
                        Ver Historial
                    </a>
                    <button onclick="editarMascota(${mascota.id})" class="flex-1 px-4 py-2 bg-slate-700 text-white rounded hover:bg-slate-600 transition font-semibold text-sm">
                        Editar
                    </button>
                    <button onclick="eliminarMascota(${mascota.id})" class="flex-1 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition font-semibold text-sm">
                        Eliminar
                    </button>
                </div>
            `;
            contenedorMascotas.appendChild(mascotaDiv);
        });
    }
}

// Agregar nueva mascota
formMascota.addEventListener("submit", async function(e) {
    e.preventDefault();

    const token = localStorage.getItem('authToken');
    if (!token) {
        alert('Debes iniciar sesión');
        return;
    }

    const mascotaData = {
        nombre: document.getElementById('nombre').value,
        especie: document.getElementById('especie').value,
        raza: document.getElementById('raza').value,
        edad: parseFloat(document.getElementById('edad').value),
        peso: document.getElementById('peso').value ? parseFloat(document.getElementById('peso').value) : null,
        foto: document.getElementById('foto').value || null,
        notas: document.getElementById('notas').value || null
    };

    try {
        const respuesta = await fetch('http://127.0.0.1:8000/api/mascotas', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify(mascotaData)
        });

        if (respuesta.ok) {
            cerrarModalMascota();
            cargarMascotas();
            mostrarToast('Mascota agregada exitosamente', 'success');
        } else {
            const error = await respuesta.json();
            mostrarToast(error.message || 'Error al agregar mascota', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarToast('Error de conexión', 'error');
    }
});

// Eliminar mascota
async function eliminarMascota(id) {
    if (!confirm('¿Estás seguro de que deseas eliminar esta mascota?')) {
        return;
    }

    const token = localStorage.getItem('authToken');
    try {
        const respuesta = await fetch(`http://127.0.0.1:8000/api/mascotas/${id}`, {
            method: 'DELETE',
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });

        if (respuesta.ok) {
            cargarMascotas();
            mostrarToast('Mascota eliminada', 'success');
        } else {
            mostrarToast('Error al eliminar', 'error');
        }
    } catch (error) {
        mostrarToast('Error de conexión', 'error');
    }
}

// Toast notifications
function mostrarToast(mensaje, tipo = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed bottom-4 right-4 px-6 py-3 rounded-lg text-white font-semibold ${
        tipo === 'success' ? 'bg-emerald-600' : tipo === 'error' ? 'bg-red-600' : 'bg-blue-600'
    }`;
    toast.textContent = mensaje;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// Cargar mascotas al iniciar
document.addEventListener('DOMContentLoaded', cargarMascotas);
