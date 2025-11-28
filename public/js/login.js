// Función para manejar el inicio de sesión
function login() {
  // Obtiene la referencia al elemento de entrada del email
  const emailInput = document.getElementById("email");
  // Obtiene la referencia al elemento de entrada de la contraseña
  const passwordInput = document.getElementById("password");

  // Obtiene el valor actual del campo email
  const email = emailInput.value;
  // Obtiene el valor actual del campo contraseña
  const password = passwordInput.value;

  // Realiza una solicitud HTTP POST a la API de login
  fetch("../api/login.php", {
    method: "POST", // Método HTTP
    headers: { "Content-Type": "application/json" }, // Encabezados indicando JSON
    body: JSON.stringify({ email, password }) // Cuerpo de la solicitud con las credenciales en JSON
  })
  .then(res => res.json()) // Convierte la respuesta del servidor a JSON
  .then(data => {
    // Verifica si la respuesta contiene un token
    if (data.token) {
      // Guarda el token en el almacenamiento local del navegador
      localStorage.setItem("token", data.token);

      // 🔥 LIMPIAR CAMPOS DESPUÉS DE LOGEAR
      // Limpia el campo de email
      emailInput.value = "";
      // Limpia el campo de contraseña
      passwordInput.value = "";

      // Redirige al usuario a la página de bienvenida
      window.location.href = "welcome.html";
    } else {
      // Si no hay token, muestra un mensaje de error en el elemento "msg"
      document.getElementById("msg").textContent = "Credenciales incorrectas";
    }
  })
  .catch(() => {
    // Si ocurre un error en la petición, muestra un mensaje de error genérico
    document.getElementById("msg").textContent = "Error del servidor";
  });
}
