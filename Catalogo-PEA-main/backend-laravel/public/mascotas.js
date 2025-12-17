// Importar Firebase
import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.7.0/firebase-app.js';
import { getStorage, ref, uploadBytes, getDownloadURL } from 'https://www.gstatic.com/firebasejs/10.7.0/firebase-storage.js';

// Configuración de Firebase - Proyecto NUEVO
const firebaseConfig = {
  apiKey: "AIzaSyAeijTCxaMWXujDvzxPV9uQfPGBud1-Q",
  projectId: "veterinaria-585fe",
  storageBucket: "veterinaria-585fe.firebasestorage.app",
  authDomain: "veterinaria-585fe.firebaseapp.com",
  messagingSenderId: "804927778876",
  appId: "1:804927778876:web:8a7ae61da3c62b05f11c09"
};

// Inicializar Firebase
let app, storage;
try {
  app = initializeApp(firebaseConfig);
  storage = getStorage(app);
  console.log('✓ Firebase inicializado correctamente');
} catch (error) {
  console.error('Error inicializando Firebase:', error);
}

const contenedorMascotas = document.getElementById("mascotas-contenedor");
const formMascota = document.getElementById("form-mascota");

// Cargar mascotas del usuario
async function cargarMascotas() {
    try {
        const token = localStorage.getItem('authToken');
        console.log('Token:', token);
        
        if (!token) {
            window.location.href = 'login.html';
            return;
        }

        console.log('Fetching /api/mascotas with token');
        
        const respuesta = await fetch("http://127.0.0.1:8000/api/mascotas", {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });

        console.log('Response status:', respuesta.status);
        console.log('Response headers:', respuesta.headers);
        
        const text = await respuesta.text();
        console.log('Response text:', text);

        if (!respuesta.ok) {
            try {
                const errorData = JSON.parse(text);
                console.error("Error response:", errorData, "Status:", respuesta.status);
                throw new Error(errorData.message || "Error al cargar mascotas");
            } catch (e) {
                throw new Error(`HTTP Error ${respuesta.status}: ${text}`);
            }
        }

        const mascotas = JSON.parse(text);
        console.log("Mascotas cargadas:", mascotas);
        mostrarMascotas(mascotas);
    } catch (error) {
        console.error("Error al cargar mascotas: ", error);
        contenedorMascotas.innerHTML = `<p class='text-red-400 text-center col-span-full'>Error al cargar mascotas: ${error.message}</p>`;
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
            
            // Construir URL de imagen
            let imagenHTML = `<div class="w-32 h-32 bg-slate-800 rounded-full mx-auto flex items-center justify-center text-4xl border-4 border-emerald-600">🐾</div>`;
            
            if (mascota.foto) {
                const fotoUrl = mascota.foto;
                console.log('Mostrando imagen:', fotoUrl);
                
                imagenHTML = `
                    <img 
                        src="${fotoUrl}" 
                        alt="${mascota.nombre}" 
                        class="w-32 h-32 object-cover rounded-full mx-auto border-4 border-emerald-600" 
                        loading="lazy"
                        onerror="
                            console.error('Error cargando imagen:', this.src);
                            this.parentElement.innerHTML='<div class=\\'w-32 h-32 bg-slate-800 rounded-full flex items-center justify-center text-4xl border-4 border-emerald-600\\'>🐾</div>';
                        "
                    >
                `;
            }
            
            mascotaDiv.innerHTML = `
                <div class="text-center mb-4">
                    ${imagenHTML}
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

// Agregar nueva mascota o actualizar existente
formMascota.addEventListener("submit", async function(e) {
    e.preventDefault();

    const token = localStorage.getItem('authToken');
    if (!token) {
        alert('Debes iniciar sesión');
        return;
    }

    try {
        mostrarToast('Guardando mascota...', 'info');
        
        let fotoUrl = null;
        
        // Subir foto a Firebase si existe
        const fotoInput = document.getElementById('foto');
        if (fotoInput.files && fotoInput.files[0]) {
            try {
                mostrarToast('Subiendo foto a Firebase...', 'info');
                const file = fotoInput.files[0];
                const timestamp = Date.now();
                const fileName = `mascotas/${timestamp}_${Math.random().toString(36).substring(7)}.${file.name.split('.').pop()}`;
                
                // Referencia al archivo en Firebase
                const fileRef = ref(storage, fileName);
                
                // Subir archivo
                const snapshot = await uploadBytes(fileRef, file);
                console.log('✓ Archivo subido a Firebase:', snapshot.ref.fullPath);
                
                // Obtener URL de descarga - la URL ya tiene token permanente
                fotoUrl = await getDownloadURL(snapshot.ref);
                console.log('✓ URL obtenida:', fotoUrl);
                
                mostrarToast('Foto subida a Firebase correctamente', 'success');
            } catch (firebaseError) {
                console.error('Error al subir foto a Firebase:', firebaseError);
                console.error('Detalles:', firebaseError.code, firebaseError.message);
                mostrarToast('Error al subir foto a Firebase: ' + firebaseError.message, 'error');
                // Continuar sin foto
                fotoUrl = null;
            }
        }
        
        // Crear FormData para enviar al backend
        const formData = new FormData();
        formData.append('nombre', document.getElementById('nombre').value);
        formData.append('especie', document.getElementById('especie').value);
        formData.append('raza', document.getElementById('raza').value);
        formData.append('edad', parseFloat(document.getElementById('edad').value));
        
        const pesoValue = document.getElementById('peso').value;
        if (pesoValue) {
            formData.append('peso', parseFloat(pesoValue));
        }
        
        // Enviar URL de Firebase si existe
        if (fotoUrl) {
            formData.append('fotoUrl', fotoUrl);
            console.log('Enviando fotoUrl:', fotoUrl);
        }
        
        formData.append('notas', document.getElementById('notas').value || null);

        // Verificar si es edición o creación
        const modal = document.getElementById('modal-agregar');
        const editId = modal.dataset.editId;
        const isEdit = !!editId;
        const url = isEdit ? `http://127.0.0.1:8000/api/mascotas/${editId}` : 'http://127.0.0.1:8000/api/mascotas';
        
        // Para Laravel, necesitamos usar _method para PUT en formularios con archivos
        if (isEdit) {
            formData.append('_method', 'PUT');
        }

        const respuesta = await fetch(url, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token
            },
            body: formData
        });

        console.log('Submit status:', respuesta.status);
        console.log('Submit response OK:', respuesta.ok);
        
        const responseText = await respuesta.text();
        console.log('Submit response text:', responseText);

        if (respuesta.ok) {
            cerrarModalMascota();
            cargarMascotas();
            const mensaje = isEdit ? 'Mascota actualizada exitosamente' : 'Mascota agregada exitosamente';
            mostrarToast(mensaje, 'success');
        } else {
            try {
                const error = JSON.parse(responseText);
                mostrarToast(error.message || 'Error al guardar mascota', 'error');
                console.error('Error response:', error);
            } catch (e) {
                mostrarToast('Error HTTP ' + respuesta.status + ': ' + responseText.substring(0, 100), 'error');
            }
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarToast(error.message || 'Error de conexión', 'error');
    }
});

// Editar mascota
async function editarMascota(id) {
    const token = localStorage.getItem('authToken');
    if (!token) {
        alert('Debes iniciar sesión');
        return;
    }

    try {
        // Obtener datos de la mascota
        const respuesta = await fetch(`http://127.0.0.1:8000/api/mascotas/${id}`, {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });

        console.log('Edit fetch status:', respuesta.status);
        
        if (!respuesta.ok) {
            const errorText = await respuesta.text();
            console.error('Edit error response:', errorText, 'Status:', respuesta.status);
            mostrarToast('Error al cargar mascota: ' + respuesta.status, 'error');
            return;
        }

        const mascota = await respuesta.json();
        console.log('Mascota data for edit:', mascota);

        // Llenar el formulario con los datos de la mascota
        document.getElementById('nombre').value = mascota.nombre;
        document.getElementById('especie').value = mascota.especie;
        document.getElementById('raza').value = mascota.raza;
        document.getElementById('edad').value = mascota.edad;
        document.getElementById('peso').value = mascota.peso || '';
        document.getElementById('notas').value = mascota.notas || '';

        // Cambiar el título y botón del modal
        const modal = document.getElementById('modal-agregar');
        const submitBtn = document.querySelector('#form-mascota button[type="submit"]');
        const h3 = document.querySelector('#modal-agregar h3');
        
        h3.textContent = 'Editar Mascota';
        submitBtn.textContent = 'Actualizar Mascota';
        
        // Guardar el ID de la mascota en el modal
        modal.dataset.editId = id;
        
        // Abrir el modal
        modal.classList.remove('hidden');

    } catch (error) {
        console.error('Error:', error);
        mostrarToast('Error al cargar mascota: ' + error.message, 'error');
    }
}

// Eliminar mascota
async function eliminarMascota(id) {
    if (!confirm('¿Estás seguro de que deseas eliminar esta mascota?')) {
        return;
    }

    const token = localStorage.getItem('authToken');
    if (!token) {
        mostrarToast('Debes iniciar sesión', 'error');
        return;
    }

    try {
        mostrarToast('Eliminando mascota...', 'info');
        
        const respuesta = await fetch(`http://127.0.0.1:8000/api/mascotas/${id}`, {
            method: 'DELETE',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json'
            }
        });

        console.log('Delete fetch status:', respuesta.status);
        
        const responseText = await respuesta.text();
        console.log('Delete response text:', responseText);
        
        if (respuesta.ok) {
            cargarMascotas();
            mostrarToast('Mascota eliminada exitosamente', 'success');
        } else {
            try {
                const errorData = JSON.parse(responseText);
                mostrarToast('Error: ' + (errorData.message || 'Error al eliminar'), 'error');
            } catch (e) {
                mostrarToast('Error HTTP ' + respuesta.status, 'error');
            }
        }
    } catch (error) {
        console.error('Delete error:', error);
        mostrarToast('Error de conexión: ' + error.message, 'error');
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

// Logout
function logout() {
    const token = localStorage.getItem('authToken');
    if (token) {
        fetch('http://127.0.0.1:8000/api/logout', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json'
            }
        }).then(() => {
            localStorage.removeItem('authToken');
            localStorage.removeItem('user');
            window.location.href = 'login.html';
        });
    } else {
        window.location.href = 'login.html';
    }
}

// Abrir modal para agregar mascota
function abrirModalMascota() {
    const modal = document.getElementById('modal-agregar');
    const h3 = document.querySelector('#modal-agregar h3');
    const submitBtn = document.querySelector('#form-mascota button[type="submit"]');
    
    // Resetear estado
    delete modal.dataset.editId;
    h3.textContent = 'Registrar Nueva Mascota';
    submitBtn.textContent = 'Guardar Mascota';
    document.getElementById('form-mascota').reset();
    document.getElementById('foto-preview').textContent = '';
    
    modal.classList.remove('hidden');
}

// Cerrar modal
function cerrarModalMascota() {
    const modal = document.getElementById('modal-agregar');
    const submitBtn = document.querySelector('#form-mascota button[type="submit"]');
    const h3 = document.querySelector('#modal-agregar h3');
    
    modal.classList.add('hidden');
    document.getElementById('form-mascota').reset();
    document.getElementById('foto-preview').textContent = '';
    
    // Resetear a valores por defecto
    delete modal.dataset.editId;
    h3.textContent = 'Registrar Nueva Mascota';
    submitBtn.textContent = 'Guardar Mascota';
}

// Hacer funciones globales
window.logout = logout;
window.abrirModalMascota = abrirModalMascota;
window.cerrarModalMascota = cerrarModalMascota;
window.editarMascota = editarMascota;
window.eliminarMascota = eliminarMascota;

// Mostrar nombre del archivo seleccionado
document.addEventListener('DOMContentLoaded', function() {
    const fotoInput = document.getElementById('foto');
    if (fotoInput) {
        fotoInput.addEventListener('change', function() {
            const fotoPreview = document.getElementById('foto-preview');
            if (this.files && this.files[0]) {
                fotoPreview.textContent = `Archivo seleccionado: ${this.files[0].name}`;
                fotoPreview.classList.remove('text-slate-400');
                fotoPreview.classList.add('text-emerald-400');
            } else {
                fotoPreview.textContent = '';
            }
        });
    }
    
    // Listener para botón de agregar mascota
    const btnAgregar = document.getElementById('btn-agregar-mascota');
    if (btnAgregar) {
        btnAgregar.addEventListener('click', abrirModalMascota);
    }
    
    cargarMascotas();
});
