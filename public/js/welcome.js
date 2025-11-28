// Función para cerrar sesión
function logout() {
  // Elimina el token del almacenamiento local
  localStorage.removeItem("token");
  // Redirige al usuario a la página de inicio (login)
  window.location.href = "index.html";
}

// Función asíncrona para cargar los datos protegidos del usuario
async function cargarDatos() {
  // Obtiene el token almacenado en localStorage
  const token = localStorage.getItem("token");

  // Realiza una petición a la API protegida enviando el token en el encabezado
  const res = await fetch("../api/welcome.php", {
    headers: { "Authorization": "Bearer " + token } // Envía el token como Bearer token
  });

  // Verifica si el estado de la respuesta es 403 (Prohibido)
  if (res.status === 403) {
    // Si es 403, redirige a la página de "no permisos"
    window.location.href = "no-permisos.html";
    // Termina la ejecución de la función
    return;
  }

  // Convierte la respuesta a JSON
  const data = await res.json();
  // Muestra el nombre del usuario en el elemento con id "usuario"
  document.getElementById("usuario").textContent = data.usuario;
  // Muestra la hora del servidor en el elemento con id "hora"
  document.getElementById("hora").textContent = data.hora;
  // Muestra el mensaje de bienvenida en el elemento con id "mensaje"
  document.getElementById("mensaje").textContent = data.mensaje;
}

// Llama a la función para cargar los datos al iniciar el script
cargarDatos();
