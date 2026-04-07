document.addEventListener('DOMContentLoaded', function() {
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const loginBtn = document.getElementById('loginModalBtn');
    const registerBtn = document.getElementById('registerModalBtn');
    const closeBtns = document.querySelectorAll('.modal-close');
    const switchToRegister = document.getElementById('switchToRegister');
    const switchToLogin = document.getElementById('switchToLogin');
    
    if (loginBtn) {
        loginBtn.onclick = function() {
            loginModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }
    
    if (registerBtn) {
        registerBtn.onclick = function() {
            registerModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }
    
    closeBtns.forEach(btn => {
        btn.onclick = function() {
            loginModal.style.display = 'none';
            registerModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
    
    if (switchToRegister) {
        switchToRegister.onclick = function(e) {
            e.preventDefault();
            loginModal.style.display = 'none';
            registerModal.style.display = 'block';
        }
    }
    
    if (switchToLogin) {
        switchToLogin.onclick = function(e) {
            e.preventDefault();
            registerModal.style.display = 'none';
            loginModal.style.display = 'block';
        }
    }
    
    window.onclick = function(event) {
        if (event.target == loginModal) {
            loginModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        if (event.target == registerModal) {
            registerModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
    

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.onsubmit = async function(e) {
            e.preventDefault();
            const formData = new FormData(loginForm);
            const errorDiv = document.getElementById('loginError');
            
            try {
                const response = await fetch('auth/ajax_login.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {

                    window.location.reload();
                } else {
                    errorDiv.style.display = 'block';
                    errorDiv.textContent = result.error;
                }
            } catch (error) {
                errorDiv.style.display = 'block';
                errorDiv.textContent = 'Ошибка соединения';
            }
        }
    }

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.onsubmit = async function(e) {
            e.preventDefault();
            const formData = new FormData(registerForm);
            const errorDiv = document.getElementById('registerError');
            const successDiv = document.getElementById('registerSuccess');
            
            try {
                const response = await fetch('auth/ajax_register.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    successDiv.style.display = 'block';
                    successDiv.textContent = result.message;
                    errorDiv.style.display = 'none';
                    registerForm.reset();
    
                    setTimeout(() => {
                        registerModal.style.display = 'none';
                        loginModal.style.display = 'block';
                        successDiv.style.display = 'none';
                    }, 2000);
                } else {
                    errorDiv.style.display = 'block';
                    errorDiv.textContent = result.error;
                    successDiv.style.display = 'none';
                }
            } catch (error) {
                errorDiv.style.display = 'block';
                errorDiv.textContent = 'Ошибка соединения';
            }
        }
    }
});