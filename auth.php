<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

iniciar_sesion();

// Si ya está logueado, redirigir al inicio
if (esta_logueado()) {
    redireccionar('index.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - BibliosMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <a href="index.php" class="back-to-home">
        ← Volver al inicio
    </a>

    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h1>BibliosMax</h1>
                <p>Accede a miles de libros</p>
            </div>

            <!-- Pestañas -->
            <div class="auth-tabs">
                <button class="auth-tab active" onclick="switchTab('login')">
                    Iniciar Sesión
                </button>
                <button class="auth-tab" onclick="switchTab('register')">
                    Registrarse
                </button>
            </div>

            <!-- Mensajes de error/éxito -->
            <div id="error-message" class="error-message"></div>
            <div id="success-message" class="success-message"></div>

            <!-- Formulario de Login -->
            <form id="login-form" class="auth-form active" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label for="login-username">Usuario o Correo</label>
                    <input 
                        type="text" 
                        id="login-username" 
                        name="username" 
                        placeholder="Ingresa tu usuario o correo"
                        required
                    >
                </div>

                <div class="form-group password-toggle">
                    <label for="login-password">Contraseña</label>
                    <input 
                        type="password" 
                        id="login-password" 
                        name="password" 
                        placeholder="Ingresa tu contraseña"
                        required
                    >
                    <button type="button" class="toggle-password-btn" onclick="togglePassword('login-password')">
                        👁️
                    </button>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember-me">
                        Recordarme
                    </label>
                    <a href="recover.php" class="forgot-link">¿Olvidaste tu contraseña?</a>
                </div>

                <button type="submit" class="submit-btn">
                    Iniciar Sesión
                </button>
            </form>

            <!-- Formulario de Registro -->
            <form id="register-form" class="auth-form" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label for="register-username">Usuario *</label>
                    <input 
                        type="text" 
                        id="register-username" 
                        name="username" 
                        placeholder="Elige un nombre de usuario"
                        minlength="3"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="register-name">Nombre *</label>
                    <input 
                        type="text" 
                        id="register-name" 
                        name="name" 
                        placeholder="Tu nombre"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="register-lastname">Apellido *</label>
                    <input 
                        type="text" 
                        id="register-lastname" 
                        name="lastname" 
                        placeholder="Tu apellido"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="register-email">Correo Electrónico *</label>
                    <input 
                        type="email" 
                        id="register-email" 
                        name="email" 
                        placeholder="correo@ejemplo.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="register-age">Edad *</label>
                    <input 
                        type="number" 
                        id="register-age" 
                        name="age" 
                        placeholder="Tu edad"
                        min="10"
                        max="120"
                        required
                        onchange="checkAge(this.value)"
                    >
                    <div id="age-warning" class="age-warning">
                        ⚠️ Los menores de 18 años tendrán acceso limitado a ciertos contenidos
                    </div>
                </div>

                <div class="form-group password-toggle">
                    <label for="register-password">Contraseña *</label>
                    <input 
                        type="password" 
                        id="register-password" 
                        name="password" 
                        placeholder="Mínimo 6 caracteres"
                        minlength="6"
                        required
                    >
                    <button type="button" class="toggle-password-btn" onclick="togglePassword('register-password')">
                        👁️
                    </button>
                </div>

                <div class="form-group password-toggle">
                    <label for="register-confirm-password">Confirmar Contraseña *</label>
                    <input 
                        type="password" 
                        id="register-confirm-password" 
                        name="confirm_password" 
                        placeholder="Repite tu contraseña"
                        minlength="6"
                        required
                    >
                    <button type="button" class="toggle-password-btn" onclick="togglePassword('register-confirm-password')">
                        👁️
                    </button>
                </div>

                <button type="submit" class="submit-btn">
                    Crear Cuenta
                </button>
            </form>
        </div>
    </div>

    <script src="js/auth.js"></script>
    <script>
        // Cambiar entre pestañas
        function switchTab(tab) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const tabs = document.querySelectorAll('.auth-tab');
            
            // Limpiar mensajes
            clearMessages();
            
            if (tab === 'login') {
                loginForm.classList.add('active');
                registerForm.classList.remove('active');
                tabs[0].classList.add('active');
                tabs[1].classList.remove('active');
            } else {
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
                tabs[0].classList.remove('active');
                tabs[1].classList.add('active');
            }
        }

        // Verificar edad
        function checkAge(age) {
            const warning = document.getElementById('age-warning');
            if (age < 18) {
                warning.classList.add('show');
            } else {
                warning.classList.remove('show');
            }
        }

        // Toggle contraseña
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const btn = input.nextElementSibling;
            
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = '🙈';
            } else {
                input.type = 'password';
                btn.textContent = '👁️';
            }
        }

        // Limpiar mensajes
        function clearMessages() {
            document.getElementById('error-message').classList.remove('show');
            document.getElementById('success-message').classList.remove('show');
        }

        // Mostrar mensaje de error
        function showError(message) {
            clearMessages();
            const errorDiv = document.getElementById('error-message');
            errorDiv.textContent = message;
            errorDiv.classList.add('show');
            
            // Scroll al mensaje
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Mostrar mensaje de éxito
        function showSuccess(message) {
            clearMessages();
            const successDiv = document.getElementById('success-message');
            successDiv.textContent = message;
            successDiv.classList.add('show');
            
            // Scroll al mensaje
            successDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Manejar login
        async function handleLogin(event) {
            event.preventDefault();
            clearMessages();
            
            const formData = new FormData(event.target);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('php/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showSuccess('¡Inicio de sesión exitoso! Redirigiendo...');
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    showError(result.message || 'Error al iniciar sesión');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error de conexión. Por favor, intenta nuevamente.');
            }
        }

        // Manejar registro
        async function handleRegister(event) {
            event.preventDefault();
            clearMessages();
            
            const formData = new FormData(event.target);
            const data = Object.fromEntries(formData);
            
            // Validar contraseñas
            if (data.password !== data.confirm_password) {
                showError('Las contraseñas no coinciden');
                return;
            }
            
            // Validar edad
            if (data.age < 10 || data.age > 120) {
                showError('Por favor, ingresa una edad válida');
                return;
            }
            
            try {
                const response = await fetch('php/register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showSuccess('¡Cuenta creada exitosamente! Redirigiendo...');
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    showError(result.message || 'Error al crear la cuenta');
                }
            } catch (error) {
                console.error('Error:', error);
                showError('Error de conexión. Por favor, intenta nuevamente.');
            }
        }
    </script>
</body>
</html>
