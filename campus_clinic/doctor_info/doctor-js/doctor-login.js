document.addEventListener('DOMContentLoaded', function () {
    const loginBtn = document.getElementById('loginBtn');

    document.getElementById('loginForm').addEventListener('submit', function () {

        const doctorEmail = document.getElementById('doctorEmail');
        const doctorPassword = document.getElementById('doctorPassword');

        if (!doctorEmail || !doctorPassword) {
            alert('Please fill-up the form');
            return;
        }
    });
});