// this for login

document.addEventListener('DOMContentLoaded', function () {
    const loginBtn = document.getElementById('loginBtn');


    document.getElementById('loginForm').addEventListener('submit', function () {
        const patientEmail = document.getElementById('user-name').value;
        const patientPassword = document.getElementById('user-password').value;

        if (!patientEmail || !patientPassword) {
            alert('Please fill up the form');
            return;
        }
    });

});
// this for email validation
document.addEventListener('DOMContentLoaded', function () {
    const ageSelect = document.getElementById('patient-age');
    for (let i = 17; i <= 100; i++) {
        const option = document.createElement('option');
        option.value = i;
        option.text = i;
        ageSelect.appendChild(option);
    }

    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');
    const signupBtn = document.getElementById('signupBtn');
    const emailInput = document.getElementById('patient-email');
    const emailMessage = document.createElement('small');
    emailMessage.id = 'emailMessage';
    emailMessage.style.display = 'block';
    emailMessage.style.marginTop = '5px';
    emailInput.insertAdjacentElement('afterend', emailMessage);

    emailInput.addEventListener('input', function () {
        const email = this.value.trim();

        if (email === '') {
            emailMessage.textContent = '';
            nextBtn.disabled = false;
            return;
        }

        if (email.length > 5 && email.includes('@gmail.com')) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'patient-php/email_validation.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.responseText.trim() === 'exists') {
                    emailMessage.textContent = 'Email already exists.';
                    emailMessage.style.color = 'red';
                    nextBtn.disabled = true;
                } else {
                    emailMessage.textContent = '';
                    nextBtn.disabled = false;
                }
            };
            xhr.send('email=' + encodeURIComponent(email));
        } else {
            emailMessage.textContent = 'Enter a valid email address.';
            emailMessage.style.color = 'red';
            nextBtn.disabled = true;
        }

    });

    nextBtn.addEventListener('click', function () {
        const firstName = document.getElementById('patient-firstname').value.trim();
        const lastName = document.getElementById('patient-lastname').value.trim();
        const email = document.getElementById('patient-email').value.trim();
        const password = document.getElementById('patient-password').value.trim();
        const age = document.getElementById('patient-age').value;
        const gender = document.getElementById('patient-gender').value;

        if (!firstName || !lastName || !email || !password || !age || !gender) {
            alert('Please fill up the form to proceed.');
            return;
        }

        step1.classList.remove('active');
        step2.classList.add('active');
    });

    prevBtn.addEventListener('click', function () {
        step2.classList.remove('active');
        step1.classList.add('active');
    });

    document.getElementById('signUpForm').addEventListener('submit', function (e) {
        const course = document.getElementById('patient-course').value;
        const yearLevel = document.getElementById('patient-year-level').value;
        const contact = document.getElementById('patient-contact-number').value;
        const address = document.getElementById('patient-address').value;

        if (!course || !yearLevel || !contact || !address) {
            e.preventDefault();
            alert('Please fill up all fields.');
            return;
        }
    });
});

// this for school id validation
document.addEventListener('DOMContentLoaded', function () {
    const schoolIdInput = document.getElementById('studentId');
    const message = document.getElementById('schoolIdMessage');
    const signupBtn = document.getElementById('signupBtn');

    schoolIdInput.addEventListener('input', function (event) {
        let value = this.value.replace(/[^0-9\-]/g, '');
        if (event.inputType !== 'deleteContentBackward') {

            if (/^\d{2}$/.test(value)) {
                value += '-';
            }
        }

        this.value = value.slice(0, 7);

        const schoolIdPattern = /^\d{2}-\d{4}$/;

        if (schoolIdPattern.test(this.value)) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'patient-php/id_validation.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.responseText.trim() === 'exists') {
                    message.textContent = 'School ID already exists.';
                    message.style.color = 'red';
                    signupBtn.disabled = true;
                } else {
                    message.textContent = '';
                    signupBtn.disabled = false;
                }
            };
            xhr.send('schoolid=' + encodeURIComponent(this.value));
        } else {
            message.textContent = 'Format must be(e.g., 23-1322)';
            message.style.color = 'orange';
            signupBtn.disabled = true;
        }
    });
});
