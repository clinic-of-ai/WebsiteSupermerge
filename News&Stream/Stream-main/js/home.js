
document.addEventListener('DOMContentLoaded', function() {

    initHeader();
    initHeroAnimation();
    initScrollAnimation();
    initTabSystem();
    initTerminal();
    initNotifications();
    initParallaxEffect();
    initCodeRain();
    initMapConnections();
    initCounters();
});



function initHeader() {
    const header = document.querySelector('.main-header');
    const menuToggle = document.querySelector('.menu-toggle');
    const navList = document.querySelector('.nav-list');
    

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
    

    const dropdowns = document.querySelectorAll('.nav-item.dropdown');
    
    dropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('.nav-link');
        const menu = dropdown.querySelector('.dropdown-menu');
        

        link.addEventListener('click', function(e) {
            if (window.innerWidth < 992) {
                e.preventDefault();
                this.parentNode.classList.toggle('show-dropdown');
                

                dropdowns.forEach(other => {
                    if (other !== dropdown && other.classList.contains('show-dropdown')) {
                        other.classList.remove('show-dropdown');
                    }
                });
            }
        });
    });
    

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            dropdowns.forEach(dropdown => {
                dropdown.classList.remove('show-dropdown');
            });
        }
    });
    

    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('section[id]');
    
    window.addEventListener('scroll', function() {
        let current = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            
            if (pageYOffset >= (sectionTop - sectionHeight / 3)) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') && link.getAttribute('href').substring(1) === current) {
                link.classList.add('active');
            }
        });
    });
}



function initHeroAnimation() {

    const glitchElements = document.querySelectorAll('.glitch-text');
    glitchElements.forEach(element => {
        element.setAttribute('data-text', element.textContent);
    });
    

    const dataPoints = document.querySelectorAll('.data-point');
    dataPoints.forEach(point => {
        const delay = Math.random() * 3;
        point.style.setProperty('--delay', `${delay}s`);
    });
    

    const heroElements = document.querySelectorAll('.hero-content > *');
    heroElements.forEach((element, index) => {
        element.classList.add('fade-in');
        element.style.opacity = '0';
        element.style.animationDelay = `${0.2 + (index * 0.2)}s`;
    });
}


function initScrollAnimation() {

    const animateElements = document.querySelectorAll('.animate-on-scroll');
    

    const options = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };
    

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const delay = element.dataset.delay || 0;
                
                setTimeout(() => {
                    element.classList.add('fade-in');
                }, delay * 1000);
                
                observer.unobserve(element);
            }
        });
    }, options);
    

    animateElements.forEach(element => {
        element.style.opacity = '0';
        observer.observe(element);
    });
    

    const parallaxSections = document.querySelectorAll('.parallax-section');
    
    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        
        parallaxSections.forEach(section => {
            const speed = section.dataset.speed || 0.1;
            const offset = scrollY * speed;
            
            section.style.transform = `translateY(${offset}px)`;
        });
    });
}


function initTabSystem() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');
    const tabIndicator = document.querySelector('.tab-indicator');
    

    if (tabButtons.length > 0 && tabIndicator) {
        const activeTab = document.querySelector('.tab-btn.active') || tabButtons[0];
        tabIndicator.style.width = `${activeTab.offsetWidth}px`;
        tabIndicator.style.transform = `translateX(${activeTab.offsetLeft}px)`;
    }
    

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {

            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanels.forEach(panel => panel.classList.remove('active'));
            

            button.classList.add('active');
            const target = button.dataset.target;
            document.querySelector(`.tab-panel[data-id="${target}"]`).classList.add('active');
            

            tabIndicator.style.width = `${button.offsetWidth}px`;
            tabIndicator.style.transform = `translateX(${button.offsetLeft}px)`;
        });
    });
    

    if (!document.querySelector('.tab-btn.active') && tabButtons.length > 0) {
        tabButtons[0].click();
    }
}


function initTerminal() {
    const terminal = document.querySelector('.terminal-content');
    if (!terminal) return;
    
    const lines = [
        { text: '> <span class="command">sudo hacklab --init</span>', delay: 500 },
        { text: 'Initializing HackLab environment...', delay: 1000 },
        { text: 'Loading security modules: <span class="success">✓</span>', delay: 300 },
        { text: 'Configuring virtual networks: <span class="success">✓</span>', delay: 300 },
        { text: 'Setting up attack vectors: <span class="success">✓</span>', delay: 300 },
        { text: 'Preparing defense mechanisms: <span class="success">✓</span>', delay: 300 },
        { text: 'HackLab environment ready!', delay: 500 },
        { text: '> <span class="command">hacklab --status</span>', delay: 1000 },
        { text: 'Current Status: OPERATIONAL', delay: 300 },
        { text: 'Security Level: MAXIMUM', delay: 300 },
        { text: 'Active Users: 1,342', delay: 300 },
        { text: 'Ongoing Simulations: 27', delay: 300 },
        { text: '> <span class="command">_</span><span class="cursor"></span>', delay: 0 }
    ];
    
    let lineIndex = 0;
    let charIndex = 0;
    let currentLine = '';
    let outputHTML = '';
    
    function typeNextChar() {
        if (lineIndex >= lines.length) return;
        
        const line = lines[lineIndex];
        

        if (line.text.includes('command') && charIndex < line.text.length) {

            if (line.text.charAt(charIndex) === '<') {

                const closingBracket = line.text.indexOf('>', charIndex);
                if (closingBracket !== -1) {
                    currentLine = line.text.substring(0, closingBracket + 1);
                    charIndex = closingBracket + 1;
                }
            } else {
                currentLine = line.text.substring(0, charIndex + 1);
                charIndex++;
            }
            

            terminal.innerHTML = outputHTML + `<div class="line">${currentLine}</div>`;
            

            setTimeout(typeNextChar, 50);
        } else {

            if (charIndex === 0) {

                currentLine = line.text;
                outputHTML += `<div class="line">${currentLine}</div>`;
                terminal.innerHTML = outputHTML;
                

                lineIndex++;
                charIndex = 0;
                

                setTimeout(typeNextChar, line.delay);
            } else {

                outputHTML += `<div class="line">${currentLine}</div>`;
                lineIndex++;
                charIndex = 0;
                

                setTimeout(typeNextChar, line.delay);
            }
        }
    }
    

    setTimeout(typeNextChar, 1000);
}


function initNotifications() {

    let container = document.querySelector('.notification-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'notification-container';
        document.body.appendChild(container);
    }
    

    const notifications = [
        { type: 'info', title: 'Welcome to HackLab', message: 'Thanks for visiting our platform.', delay: 2000 },
        { type: 'success', title: 'New Feature', message: 'Advanced penetration testing module now available.', delay: 5000 }
    ];
    

    notifications.forEach((notif, index) => {
        setTimeout(() => {
            showNotification(notif.type, notif.title, notif.message);
        }, notif.delay);
    });
    

    window.showNotification = function(type, title, message, duration = 5000) {

        const notification = document.createElement('div');
        notification.className = 'notification';
        

        notification.innerHTML = `
            <div class="notification-icon ${type}">
                <i class="fas ${getIconForType(type)}"></i>
            </div>
            <div class="notification-content">
                <div class="notification-title">${title}</div>
                <div class="notification-message">${message}</div>
            </div>
            <button class="notification-close">
                <i class="fas fa-times"></i>
            </button>
        `;
        

        container.appendChild(notification);
        

        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            removeNotification(notification);
        });
        

        setTimeout(() => {
            removeNotification(notification);
        }, duration);
    };
    

    function removeNotification(notification) {
        notification.classList.add('removing');
        

        setTimeout(() => {
            notification.remove();
        }, 300);
    }
    

    function getIconForType(type) {
        switch (type) {
            case 'success': return 'fa-check';
            case 'error': return 'fa-exclamation-circle';
            case 'warning': return 'fa-exclamation-triangle';
            case 'info': 
            default: return 'fa-info-circle';
        }
    }
}


function initParallaxEffect() {
    const parallaxImages = document.querySelectorAll('.parallax-image');
    
    document.addEventListener('mousemove', (e) => {
        const x = e.clientX / window.innerWidth - 0.5;
        const y = e.clientY / window.innerHeight - 0.5;
        
        parallaxImages.forEach(image => {
            const speed = image.dataset.speed || 20;
            const moveX = x * speed;
            const moveY = y * speed;
            
            image.style.transform = `translate(${moveX}px, ${moveY}px)`;
        });
    });
}


function initCodeRain() {
    const codeRain = document.querySelector('.code-rain');
    if (!codeRain) return;
    
    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d');
    
    codeRain.appendChild(canvas);
    

    function resizeCanvas() {
        canvas.width = codeRain.offsetWidth;
        canvas.height = codeRain.offsetHeight;
    }
    
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    

    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789$#@%&*()=+{}[]<>?/\\|';
    

    const fontSize = 14;
    const columns = Math.floor(canvas.width / fontSize);
    const drops = [];
    
    for (let i = 0; i < columns; i++) {
        drops[i] = Math.floor(Math.random() * -canvas.height / fontSize);
    }
    

    function draw() {

        ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        

        ctx.fillStyle = '#ff6b01';
        ctx.font = `${fontSize}px monospace`;
        

        for (let i = 0; i < drops.length; i++) {

            const char = chars[Math.floor(Math.random() * chars.length)];
            

            ctx.fillText(char, i * fontSize, drops[i] * fontSize);
            

            drops[i]++;
            

            if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = Math.floor(Math.random() * -10);
            }
        }
    }
    

    setInterval(draw, 50);
}


function initMapConnections() {
    const mapContainer = document.querySelector('.map-container');
    if (!mapContainer) return;
    

    const points = [
        { x: '20%', y: '30%' },  
        { x: '45%', y: '25%' },  
        { x: '60%', y: '35%' },  
        { x: '50%', y: '60%' },  
        { x: '25%', y: '65%' },  
        { x: '80%', y: '70%' }   
    ];
    
    const mapPoints = document.querySelector('.map-points');
    const mapConnections = document.querySelector('.map-connections');
    

    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('width', '100%');
    svg.setAttribute('height', '100%');
    mapConnections.appendChild(svg);
    

    points.forEach((point, index) => {
        const pointElement = document.createElement('div');
        pointElement.className = 'map-point';
        pointElement.style.left = point.x;
        pointElement.style.top = point.y;
        pointElement.innerHTML = '<div class="point-pulse"></div>';
        pointElement.dataset.index = index;
        mapPoints.appendChild(pointElement);
    });
    

    const pointElements = document.querySelectorAll('.map-point');
    

    function createRandomConnections() {

        svg.innerHTML = '';
        

        for (let i = 0; i < pointElements.length; i++) {
            const startPoint = pointElements[i];
            

            const connectionCount = Math.floor(Math.random() * 3) + 1;
            
            for (let j = 0; j < connectionCount; j++) {

                let endIndex;
                do {
                    endIndex = Math.floor(Math.random() * pointElements.length);
                } while (endIndex === i);
                
                const endPoint = pointElements[endIndex];
                

                const startRect = startPoint.getBoundingClientRect();
                const endRect = endPoint.getBoundingClientRect();
                const mapRect = mapContainer.getBoundingClientRect();
                
                const startX = startRect.left - mapRect.left + startRect.width / 2;
                const startY = startRect.top - mapRect.top + startRect.height / 2;
                const endX = endRect.left - mapRect.left + endRect.width / 2;
                const endY = endRect.top - mapRect.top + endRect.height / 2;
                

                const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                line.setAttribute('x1', startX);
                line.setAttribute('y1', startY);
                line.setAttribute('x2', endX);
                line.setAttribute('y2', endY);
                line.setAttribute('stroke', 'rgba(255, 107, 1, 0.3)');
                line.setAttribute('stroke-width', '1');
                line.setAttribute('stroke-dasharray', '4,4');
                

                const length = Math.sqrt(Math.pow(endX - startX, 2) + Math.pow(endY - startY, 2));
                line.innerHTML = `
                    <animate attributeName="stroke-dashoffset" 
                             from="${length}" to="0" 
                             dur="${Math.random() * 3 + 2}s" 
                             repeatCount="indefinite" />
                `;
                
                svg.appendChild(line);
            }
        }
    }
    

    createRandomConnections();
    

    setInterval(createRandomConnections, 8000);
}


function initCounters() {
    const counters = document.querySelectorAll('.counter-value');
    

    const options = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };
    

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.dataset.target);
                const duration = parseInt(counter.dataset.duration) || 2000;
                const increment = target / (duration / 16);
                
                let current = 0;
                
                const updateCounter = () => {
                    current += increment;
                    
                    if (current < target) {
                        counter.textContent = Math.ceil(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };
                
                updateCounter();
                observer.unobserve(counter);
            }
        });
    }, options);
    

    counters.forEach(counter => {
        observer.observe(counter);
    });
}