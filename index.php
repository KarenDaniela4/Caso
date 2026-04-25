<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de Login API</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        .login-card { border: 1px solid #ccc; padding: 20px; border-radius: 8px; width: 300px; }
        input { width: 100%; margin-bottom: 10px; padding: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-card">
        <h3>Iniciar Sesión</h3>
        <input type="email" id="email" placeholder="Correo (test@correo.com)">
        <input type="password" id="pass" placeholder="Contraseña (123456)">
        <button onclick="probarLogin()">Entrar</button>
        <p id="respuesta" style="margin-top: 15px; font-weight: bold;"></p>
    </div>

    <script>
        async function probarLogin() {
            const email = document.getElementById('email').value;
            const password = document.getElementById('pass').value;
            const respuestaTxt = document.getElementById('respuesta');

            try {
                const response = await fetch('login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();
                
                if (response.ok) {
                    respuestaTxt.style.color = "green";
                    respuestaTxt.innerText = "✅ " + data.message;
                } else {
                    respuestaTxt.style.color = "red";
                    respuestaTxt.innerText = "❌ " + data.message;
                }
            } catch (error) {
                respuestaTxt.innerText = "Error al conectar con la API";
            }
        }
    </script>
</body>
</html>