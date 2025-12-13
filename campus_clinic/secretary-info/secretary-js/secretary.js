document.addEventListener('DOMContentLoaded', function () {
    const loginBtn = document.getElementById('loginBtn');

    document.getElementById('loginForm').addEventListener('submit', function () {

        const secretaryUserame = document.getElementById('secretaryUsername').value;
        const password = document.getElementById('password').value;

        if (!secretaryUsername || !password) {
            alert('Please fill up the Form');
            return;
        }

    });
});