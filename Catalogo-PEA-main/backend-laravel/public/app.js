// Toast de notificación
function mostrarToast(mensaje, tipo = 'success') {
    let toast = document.getElementById('toast-msg');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toast-msg';
        toast.className = 'fixed top-6 right-6 z-50 px-6 py-3 rounded-lg shadow-lg text-lg font-bold';
        document.body.appendChild(toast);
    }
    toast.textContent = mensaje;
    toast.className = 'fixed top-6 right-6 z-50 px-6 py-3 rounded-lg shadow-lg text-lg font-bold ' +
        (tipo === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white');
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 2200);
}

// Emojis para servicios
const serviciosEmoji = {
    'Consulta General': '🩺',
    'Vacunación': '💉',
    'Cirugía': '🔬',
    'Limpieza Dental': '🦷',
    'Grooming': '✂️',
    'Análisis Clínico': '🔍',
    'Emergencia': '🚑',
    'Internación': '🏨'
};

// Cargar servicios desde API
async function cargarServicios() {
    try {
        const response = await fetch('http://127.0.0.1:8000/api/servicios');
        const servicios = await response.json();
        
        const grid = document.getElementById('servicios-grid');
        if (!grid) return;
        
        grid.innerHTML = '';
        
        servicios.forEach(servicio => {
            const emoji = serviciosEmoji[servicio.nombre] || '💼';
            const card = document.createElement('div');
            card.className = 'bg-slate-900/80 border border-emerald-600 rounded-lg p-6 text-center hover:bg-slate-800 transition shadow-lg';
            card.innerHTML = `
                <span class="text-5xl mb-4 block">${emoji}</span>
                <h4 class="text-2xl font-bold text-emerald-300 mb-2">${servicio.nombre}</h4>
                <p class="text-slate-300 mb-3">${servicio.descripcion}</p>
                <p class="text-xl font-bold text-emerald-400">$${parseFloat(servicio.precio).toFixed(2)}</p>
            `;
            grid.appendChild(card);
        });
    } catch (error) {
        console.error('Error cargando servicios:', error);
        const grid = document.getElementById('servicios-grid');
        if (grid) {
            grid.innerHTML = '<div class="col-span-full text-center text-red-400">Error al cargar servicios</div>';
        }
    }
}

// Inicialización de la página principal
document.addEventListener("DOMContentLoaded", () => {
    // Mensaje de bienvenida
    const token = localStorage.getItem('authToken');
    if (token) {
        console.log('Usuario autenticado en PetCare');
    }
    
    // Cargar servicios
    cargarServicios();
});