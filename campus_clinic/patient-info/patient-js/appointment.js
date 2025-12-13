const today = new Date().toISOString().split('T')[0];
document.getElementById('date').setAttribute('min', today);

document.getElementById('doctor').addEventListener('change', function () {
    const specializationSelect = document.getElementById('specialization');
    specializationSelect.innerHTML = '';
    const specialization = this.options[this.selectedIndex].getAttribute('data-specialization');

    if (specialization) {
        const option = document.createElement('option');
        option.value = specialization;
        option.textContent = specialization;
        specializationSelect.appendChild(option);
    } else {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = 'Specialization';
        specializationSelect.appendChild(option);
    }
});

function observeFadeIn() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    document.querySelectorAll('.fade-in').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    observeFadeIn();

    const deleteForms = document.querySelectorAll('form[action="delete"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!confirm('Are you sure you want to permanently delete this cancelled appointment?')) {
                e.preventDefault();
            }
        });
    });
});