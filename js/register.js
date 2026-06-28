// Registration page specific JavaScript

document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.querySelector('form');
    const passwordField = document.getElementById('password');
    const passwordConfirmField = document.getElementById('password_confirm');
    
    if (registerForm) {
        // Password match validation
        registerForm.addEventListener('submit', function(e) {
            if (passwordField && passwordConfirmField) {
                if (passwordField.value !== passwordConfirmField.value) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                    return false;
                }
            }
            console.log('Registration form submitted');
        });
    }
});
