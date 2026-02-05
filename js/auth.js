// BibliosMax - Autenticación JavaScript

// Validaciones del lado del cliente
const AuthValidator = {
    // Validar nombre de usuario
    validateUsername: function(username) {
        const errors = [];
        
        if (username.length < 3) {
            errors.push('El usuario debe tener al menos 3 caracteres');
        }
        
        if (username.length > 50) {
            errors.push('El usuario no puede tener más de 50 caracteres');
        }
        
        if (!/^[a-zA-Z0-9_]+$/.test(username)) {
            errors.push('El usuario solo puede contener letras, números y guiones bajos');
        }
        
        return errors;
    },
    
    // Validar email
    validateEmail: function(email) {
        const errors = [];
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (!emailRegex.test(email)) {
            errors.push('El correo electrónico no es válido');
        }
        
        return errors;
    },
    
    // Validar contraseña
    validatePassword: function(password) {
        const errors = [];
        
        if (password.length < 6) {
            errors.push('La contraseña debe tener al menos 6 caracteres');
        }
        
        if (password.length > 100) {
            errors.push('La contraseña es demasiado larga');
        }
        
        return errors;
    },
    
    // Validar edad
    validateAge: function(age) {
        const errors = [];
        const ageNum = parseInt(age);
        
        if (isNaN(ageNum)) {
            errors.push('La edad debe ser un número válido');
        }
        
        if (ageNum < 10) {
            errors.push('Debes tener al menos 10 años para registrarte');
        }
        
        if (ageNum > 120) {
            errors.push('Por favor ingresa una edad válida');
        }
        
        return errors;
    },
    
    // Validar que las contraseñas coincidan
    validatePasswordMatch: function(password, confirmPassword) {
        if (password !== confirmPassword) {
            return ['Las contraseñas no coinciden'];
        }
        return [];
    }
};

// Validación en tiempo real
document.addEventListener('DOMContentLoaded', function() {
    // Validar usuario en tiempo real
    const usernameInput = document.getElementById('register-username');
    if (usernameInput) {
        usernameInput.addEventListener('blur', function() {
            const errors = AuthValidator.validateUsername(this.value);
            showFieldErrors(this, errors);
        });
    }
    
    // Validar email en tiempo real
    const emailInput = document.getElementById('register-email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            const errors = AuthValidator.validateEmail(this.value);
            showFieldErrors(this, errors);
        });
    }
    
    // Validar contraseña en tiempo real
    const passwordInput = document.getElementById('register-password');
    if (passwordInput) {
        passwordInput.addEventListener('blur', function() {
            const errors = AuthValidator.validatePassword(this.value);
            showFieldErrors(this, errors);
        });
    }
    
    // Validar edad en tiempo real
    const ageInput = document.getElementById('register-age');
    if (ageInput) {
        ageInput.addEventListener('blur', function() {
            const errors = AuthValidator.validateAge(this.value);
            showFieldErrors(this, errors);
        });
    }
    
    // Validar confirmación de contraseña
    const confirmPasswordInput = document.getElementById('register-confirm-password');
    if (confirmPasswordInput && passwordInput) {
        confirmPasswordInput.addEventListener('blur', function() {
            const errors = AuthValidator.validatePasswordMatch(
                passwordInput.value,
                this.value
            );
            showFieldErrors(this, errors);
        });
    }
});

// Mostrar errores en un campo específico
function showFieldErrors(field, errors) {
    // Remover errores previos
    const prevError = field.parentElement.querySelector('.field-error');
    if (prevError) {
        prevError.remove();
    }
    
    // Remover clase de error
    field.classList.remove('error');
    
    // Si hay errores, mostrarlos
    if (errors.length > 0) {
        field.classList.add('error');
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.textContent = errors[0]; // Mostrar solo el primer error
        
        field.parentElement.appendChild(errorDiv);
    }
}

// Fuerza de contraseña
function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^a-zA-Z0-9]/.test(password)) strength++;
    
    return {
        score: strength,
        label: strength <= 2 ? 'Débil' : strength <= 4 ? 'Media' : 'Fuerte',
        color: strength <= 2 ? '#e74c3c' : strength <= 4 ? '#f39c12' : '#27ae60'
    };
}

// Mostrar indicador de fuerza de contraseña
const registerPassword = document.getElementById('register-password');
if (registerPassword) {
    registerPassword.addEventListener('input', function() {
        let indicator = document.getElementById('password-strength');
        
        if (!indicator) {
            indicator = document.createElement('div');
            indicator.id = 'password-strength';
            indicator.className = 'password-strength';
            this.parentElement.appendChild(indicator);
        }
        
        if (this.value.length > 0) {
            const strength = checkPasswordStrength(this.value);
            indicator.innerHTML = `
                <div class="strength-bar">
                    <div class="strength-fill" style="width: ${(strength.score / 6) * 100}%; background-color: ${strength.color}"></div>
                </div>
                <span style="color: ${strength.color}; font-size: 0.85rem;">Contraseña ${strength.label}</span>
            `;
            indicator.style.display = 'block';
        } else {
            indicator.style.display = 'none';
        }
    });
}

// Prevenir envío múltiple de formularios
let isSubmitting = false;

function preventMultipleSubmit(event, handler) {
    if (isSubmitting) {
        event.preventDefault();
        return false;
    }
    
    isSubmitting = true;
    
    // Permitir envío nuevamente después de 3 segundos
    setTimeout(() => {
        isSubmitting = false;
    }, 3000);
    
    return handler(event);
}

// Auto-completar recordar usuario
document.addEventListener('DOMContentLoaded', function() {
    const rememberCheckbox = document.getElementById('remember-me');
    const savedUsername = localStorage.getItem('saved_username');
    
    if (savedUsername && rememberCheckbox) {
        const loginUsername = document.getElementById('login-username');
        if (loginUsername) {
            loginUsername.value = savedUsername;
            rememberCheckbox.checked = true;
        }
    }
    
    // Guardar usuario si se marca recordar
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function() {
            const username = document.getElementById('login-username').value;
            if (rememberCheckbox && rememberCheckbox.checked) {
                localStorage.setItem('saved_username', username);
            } else {
                localStorage.removeItem('saved_username');
            }
        });
    }
});

// Estilos dinámicos para errores de campo
const style = document.createElement('style');
style.textContent = `
    .field-error {
        color: #e74c3c;
        font-size: 0.85rem;
        margin-top: 0.3rem;
        animation: fadeIn 0.3s ease;
    }
    
    input.error {
        border-color: #e74c3c !important;
    }
    
    .password-strength {
        margin-top: 0.5rem;
        display: none;
    }
    
    .strength-bar {
        height: 4px;
        background-color: #e0e0e0;
        border-radius: 2px;
        overflow: hidden;
        margin-bottom: 0.3rem;
    }
    
    .strength-fill {
        height: 100%;
        transition: width 0.3s ease, background-color 0.3s ease;
    }
`;
document.head.appendChild(style);
