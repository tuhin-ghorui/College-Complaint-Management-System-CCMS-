// Login page specific JavaScript

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('form');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            // You can add form validation here if needed
            console.log('Login form submitted');
        });
    }
});
