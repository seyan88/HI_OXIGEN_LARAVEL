// Authentication Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Form validation
    const loginForm = document.querySelector('.login-form');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (username.length < 3) {
                e.preventDefault();
                showError('Username minimal 3 karakter!');
                return false;
            }
            
            if (password.length < 3) {
                e.preventDefault();
                showError('Password minimal 3 karakter!');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';
            }
        });
    }
    
    // Auto-focus username field
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        usernameInput.focus();
    }
    
    // Enter key support
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && loginForm) {
                loginForm.submit();
            }
        });
    }
    
    // Shake animation on error
    const alertError = document.querySelector('.alert-error');
    if (alertError) {
        alertError.style.animation = 'shake 0.5s';
        
        setTimeout(() => {
            alertError.style.animation = '';
        }, 500);
    }
});

// Show error message
function showError(message) {
    const existingAlert = document.querySelector('.alert-error');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alert = document.createElement('div');
    alert.className = 'alert alert-error';
    alert.textContent = message;
    alert.style.animation = 'shake 0.5s';
    
    const loginForm = document.querySelector('.login-form');
    if (loginForm) {
        loginForm.insertBefore(alert, loginForm.firstChild);
    }
    
    setTimeout(() => {
        alert.remove();
    }, 5000);
}

// Add shake animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
`;
document.head.appendChild(style);

// Password visibility toggle (if needed in future)
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
    }
}