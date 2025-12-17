// Importar Firebase
import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.7.0/firebase-app.js';
import { getStorage, ref, uploadBytes, getDownloadURL } from 'https://www.gstatic.com/firebasejs/10.7.0/firebase-storage.js';

// Configuración de Firebase (del proyecto vete-dd3cf)
const firebaseConfig = {
  apiKey: "AIzaSyBUNY7pLDDxvTZs2WBGrQ_e4SLb0T_t_Ec",
  authDomain: "vete-dd3cf.firebaseapp.com",
  projectId: "vete-dd3cf",
  storageBucket: "vete-dd3cf.appspot.com",
  messagingSenderId: "107491930914072789592",
  appId: "1:107491930914072789592:web:a1b2c3d4e5f6g7h8i9j0k1l2"
};

// Inicializar Firebase
const app = initializeApp(firebaseConfig);
const storage = getStorage(app);

export { storage, ref, uploadBytes, getDownloadURL };
