document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    initializeAnimations();
});

function initializeApp() {

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });


    const searchForm = document.querySelector('.search-container');
    const searchInput = document.querySelector('.search-input');
    
    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', function(e) {
            if (searchInput.value.trim() === '') {
                e.preventDefault();
                searchInput.focus();
                return;
            }
            showLoading();
        });


        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && this.value.trim() !== '') {
                showLoading();
            }
        });


        searchInput.addEventListener('input', function() {
            if (this.value === '') {
                const clearBtn = document.querySelector('.clear-search');
                if (clearBtn) clearBtn.remove();
            } else {
                addClearButton();
            }
        });
    }


    const refreshInterval = localStorage.getItem('autoRefresh');
    if (refreshInterval !== 'disabled') {
        setInterval(checkForUpdates, 300000); 
    }


    observeNewsCards();
}

function initializeAnimations() {

    const cards = document.querySelectorAll('.news-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in');
    });


    window.addEventListener('scroll', handleParallax);
}

function handleParallax() {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero-section');
    if (hero) {
        const rate = scrolled * -0.5;
        hero.style.transform = `translateY(${rate}px)`;
    }
}

function observeNewsCards() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    document.querySelectorAll('.news-card').forEach(card => {
        observer.observe(card);
    });
}

function addClearButton() {
    const searchContainer = document.querySelector('.search-container');
    const existingClear = document.querySelector('.clear-search');
    
    if (!existingClear && searchContainer) {
        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'clear-search';
        clearBtn.innerHTML = '×';
        clearBtn.onclick = clearSearch;
        searchContainer.appendChild(clearBtn);
    }
}

function clearSearch() {
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
    }
    window.location.href = window.location.pathname;
}

function filterNews(category) {
    showLoading();
    

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    event.target.classList.add('active');
    

    setTimeout(() => {
        window.location.href = `?filter=${category}`;
    }, 200);
}

function showLoading() {
    const newsGrid = document.querySelector('.news-grid');
    if (newsGrid) {
        newsGrid.style.opacity = '0.5';
        newsGrid.innerHTML = `
            <div class="loading">
                <div class="spinner"></div>
                <p style="margin-top: 1rem; color: var(--text-body);">Loading latest news...</p>
            </div>
        `;
    }
}

function checkForUpdates() {
    const currentUrl = new URL(window.location);
    const params = new URLSearchParams(currentUrl.search);
    params.set('ajax', '1');
    params.set('check', 'updates');
    
    fetch(`api/check-updates.php?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            if (data.hasUpdates) {
                showUpdateNotification(data.newCount || 0);
            }
        })
        .catch(error => {
            console.log('Update check failed:', error);
        });
}

function showUpdateNotification(count = 0) {

    const existing = document.querySelector('.update-notification');
    if (existing) existing.remove();

    const notification = document.createElement('div');
    notification.className = 'update-notification';
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-text">
                ${count > 0 ? `${count} new articles available!` : 'New articles available!'}
            </span>
            <div class="notification-actions">
                <button onclick="location.reload()" class="refresh-btn">Refresh</button>
                <button onclick="this.closest('.update-notification').remove()" class="close-btn">×</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(notification);
    

    setTimeout(() => {
        if (notification.parentElement) {
            notification.classList.add('fade-out');
            setTimeout(() => notification.remove(), 300);
        }
    }, 15000);
}


function getHeadlinesForStream(limit = 10) {
    const headlines = [];
    const cards = document.querySelectorAll('.news-card');
    
    Array.from(cards).slice(0, limit).forEach(card => {
        const title = card.dataset.title;
        const source = card.querySelector('.news-source')?.textContent;
        const image = card.querySelector('.news-image')?.src;
        const url = card.querySelector('.news-title a')?.href;
        const date = card.querySelector('.news-date')?.textContent;
        
        headlines.push({
            title: title,
            source: source || 'Unknown',
            image: image || null,
            url: url || '#',
            publishedAt: date || 'Recently'
        });
    });
    
    return headlines;
}

function exportHeadlinesJSON() {
    const headlines = getHeadlinesForStream();
    const exportData = {
        timestamp: new Date().toISOString(),
        count: headlines.length,
        headlines: headlines
    };
    
    const blob = new Blob([JSON.stringify(exportData, null, 2)], {
        type: 'application/json'
    });
    
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `headlines-${new Date().toISOString().split('T')[0]}.json`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}


document.addEventListener('keydown', function(e) {

    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    }
    

    if (e.key === 'Escape') {
        const searchInput = document.querySelector('.search-input');
        if (searchInput && document.activeElement === searchInput) {
            searchInput.blur();
        }
    }
});


function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}


window.addEventListener('scroll', debounce(handleParallax, 10));