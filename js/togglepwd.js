const togglePassword = document.querySelector('#togglePwd');
const password = document.querySelector('#password');

togglePassword.addEventListener('click', function () {
    // Toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    
    // Toggle the icon appearance (eye / eye-slash)
    this.classList.toggle('bi-eye-slash-fill');
});