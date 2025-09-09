document.addEventListener('DOMContentLoaded', function() {

    const authContainer = document.querySelector('.auth-container');
    if (authContainer) {
        const particles = document.createElement('div');
        particles.className = 'particles';
        authContainer.appendChild(particles);
        
        for (let i = 0; i < 50; i++) {
            createParticle();
        }
    }
    

    initHeader();
    

    initPasswordStrength();
    

    const form = document.querySelector('.auth-form');
    if (form) {
        form.addEventListener('submit', function() {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.classList.add('btn-loading');
            submitBtn.innerHTML = 'Processing...';
        });
    }
});

function createParticle() {
    const particles = document.querySelector('.particles');
    if (!particles) return;
    
    const particle = document.createElement('div');
    particle.className = 'particle';
    
    const size = Math.random() * 5 + 1;
    const posX = Math.random() * 100;
    const posY = Math.random() * 100;
    const duration = Math.random() * 20 + 10;
    const delay = Math.random() * 5;
    
    particle.style.width = `${size}px`;
    particle.style.height = `${size}px`;
    particle.style.left = `${posX}%`;
    particle.style.top = `${posY}%`;
    particle.style.opacity = Math.random() * 0.5 + 0.1;
    particle.style.animation = `float-particle ${duration}s linear ${delay}s infinite`;
    
    particles.appendChild(particle);
}


function initHeader() {
    const header = document.querySelector('.main-header');
    const menuToggle = document.querySelector('.menu-toggle');
    const navList = document.querySelector('.nav-list');
    
    if (!header || !menuToggle || !navList) return;
    

    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    

    menuToggle.addEventListener('click', function() {
        navList.classList.toggle('active');
        

        const spans = menuToggle.querySelectorAll('span');
        spans.forEach(span => span.classList.toggle('active'));
    });
    

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.main-nav') && !event.target.closest('.menu-toggle')) {
            navList.classList.remove('active');
            
            const spans = menuToggle.querySelectorAll('span');
            spans.forEach(span => span.classList.remove('active'));
        }
    });
}

function initPasswordStrength() {
    const passwordInput = document.querySelector('#password');
    if (!passwordInput) return;
    

    const strengthMeter = document.createElement('div');
    strengthMeter.className = 'password-strength';
    const meter = document.createElement('div');
    meter.className = 'password-strength-meter';
    strengthMeter.appendChild(meter);
    
    const strengthText = document.createElement('div');
    strengthText.className = 'password-strength-text';
    

    passwordInput.parentNode.insertBefore(strengthMeter, passwordInput.nextSibling.nextSibling);
    passwordInput.parentNode.insertBefore(strengthText, strengthMeter.nextSibling);
    

    passwordInput.addEventListener('input', function() {
        const val = passwordInput.value;
        let strength = 0;
        

        const minLength = parseInt(passwordInput.dataset.minLength || 8);
        
        if (val.length >= minLength) strength += 1;
        if (val.match(/[a-z]/) && val.match(/[A-Z]/)) strength += 1;
        if (val.match(/\d/)) strength += 1;
        if (val.match(/[^a-zA-Z\d]/)) strength += 1;
        

        meter.className = 'password-strength-meter';
        strengthText.textContent = '';
        
        if (val.length === 0) {
            meter.style.width = '0';
        } else {
            switch(strength) {
                case 0:
                case 1:
                    meter.classList.add('weak');
                    strengthText.textContent = 'Weak';
                    break;
                case 2:
                    meter.classList.add('medium');
                    strengthText.textContent = 'Medium';
                    break;
                case 3:
                    meter.classList.add('strong');
                    strengthText.textContent = 'Strong';
                    break;
                case 4:
                    meter.classList.add('very-strong');
                    strengthText.textContent = 'Very Strong';
                    break;
            }
        }
    });
}