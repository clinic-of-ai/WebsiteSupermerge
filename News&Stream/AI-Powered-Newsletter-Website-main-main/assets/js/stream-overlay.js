class StreamOverlay {
    constructor() {
        this.apiEndpoint = 'api/stream-data.php';
        this.refreshInterval = 30000; 
        this.currentFilter = 'top';
        this.maxHeadlines = 5;
        this.lastUpdate = null;
        this.breakingNewsKeywords = ['breaking', 'urgent', 'alert', 'emergency', 'developing'];
        this.contentMode = 'auto'; 
        this.useCustomHeadlines = false;
        
        this.init();
    }

    init() {
        this.loadSettings();
        this.loadHeadlines();
        this.startAutoRefresh();
        this.setupEventListeners();
        this.detectBreakingNews();
    setTimeout(() => {
        this.updateHeadlineSlots();
        this.updatePreview();
        this.updateStatusIndicators();
    }, 100)
    }

    loadSettings() {

        const urlParams = new URLSearchParams(window.location.search);
        
        this.currentFilter = urlParams.get('filter') || 'top';
        this.maxHeadlines = parseInt(urlParams.get('limit')) || 5;
        this.refreshInterval = (parseInt(urlParams.get('refresh_rate')) || 30) * 1000;
        this.contentMode = urlParams.get('content_mode') || 'auto';
        this.useCustomHeadlines = urlParams.get('use_custom_headlines') === 'true';
        
        console.log('Stream Overlay Settings:', {
            filter: this.currentFilter,
            limit: this.maxHeadlines,
            refreshRate: this.refreshInterval / 1000 + 's',
            contentMode: this.contentMode,
            useCustomHeadlines: this.useCustomHeadlines
        });
    }

    async loadHeadlines() {
        try {
            let response;
            

            switch (this.contentMode) {
                case 'auto':

                    response = await fetch(`${this.apiEndpoint}?filter=${this.currentFilter}&limit=${this.maxHeadlines}&mode=auto`);
                    break;
                    
                case 'manual':

                    response = await fetch(`${this.apiEndpoint}?filter=${this.currentFilter}&limit=${this.maxHeadlines}&mode=manual`);
                    break;
                    
                case 'custom_only':

                    response = await fetch(`${this.apiEndpoint}?limit=${this.maxHeadlines}&mode=custom_only`);
                    break;
                    
                default:
                    response = await fetch(`${this.apiEndpoint}?filter=${this.currentFilter}&limit=${this.maxHeadlines}`);
            }
            
            const data = await response.json();
            
            if (data.success && data.headlines) {
                this.updateTicker(data.headlines);
                this.updateHeadlinesPanel(data.headlines);
                this.lastUpdate = new Date();
                

                this.checkBreakingNews(data.headlines);
                

                console.log(`Loaded ${data.headlines.length} headlines in ${this.contentMode} mode`);
                if (data.custom_count) {
                    console.log(`Custom headlines: ${data.custom_count}`);
                }
            } else {
                throw new Error(data.error || 'Failed to load headlines');
            }
        } catch (error) {
            console.error('Failed to load headlines:', error);
            this.showError('Failed to load news data: ' + error.message);
        }
    }

    updateTicker(headlines) {
        const tickerContent = document.getElementById('tickerContent');
        if (!tickerContent) return;

        if (headlines.length === 0) {
            tickerContent.innerHTML = `
                <div class="ticker-item">
                    <span class="ticker-label">INFO</span>
                    <span class="ticker-text">No headlines available in ${this.contentMode} mode</span>
                </div>
            `;
            return;
        }

        const tickerItems = headlines.map((headline, index) => {
            const timeAgo = this.getTimeAgo(headline.publishedAt);
            const isCustom = headline.isCustom || false;
            const customClass = isCustom ? 'ticker-custom' : '';
            
            return `
                <div class="ticker-item ${customClass}">
                    <span class="ticker-label ${isCustom ? 'custom-source' : ''}">${headline.source}</span>
                    <span class="ticker-text">${headline.title}</span>
                    <span class="ticker-time" style="margin-left: 12px; color: #B0B8C0; font-size: 11px;">${timeAgo}</span>
                </div>
            `;
        }).join('');

        tickerContent.innerHTML = tickerItems;
        

        tickerContent.style.animation = 'none';
        tickerContent.offsetHeight; 
        tickerContent.style.animation = 'scroll-left 60s linear infinite';
    }

    updateHeadlinesPanel(headlines) {
        const headlinesList = document.getElementById('headlinesList');
        if (!headlinesList) return;

        if (headlines.length === 0) {
            headlinesList.innerHTML = `
                <div class="empty-state">
                    <p>No headlines available</p>
                    <small>Content Mode: ${this.contentMode.toUpperCase()}</small>
                </div>
            `;
            return;
        }

        const headlinesHTML = headlines.map((headline, index) => {
            const timeAgo = this.getTimeAgo(headline.publishedAt);
            const isCustom = headline.isCustom || false;
            const priorityClass = headline.priority > 7 ? 'high-priority' : '';
            const customClass = isCustom ? 'custom-headline' : '';
            
            return `
                <div class="headline-item ${priorityClass} ${customClass}" style="animation-delay: ${index * 0.1}s">
                    <div class="headline-title">${this.truncateText(headline.title, 80)}</div>
                    <div class="headline-meta">
                        <span class="headline-source ${isCustom ? 'custom-source' : ''}">${headline.source}</span>
                        <span class="headline-time">${timeAgo}</span>
                    </div>
                    ${isCustom ? '<div class="custom-indicator">CUSTOM</div>' : ''}
                </div>
            `;
        }).join('');

        headlinesList.innerHTML = headlinesHTML;
        headlinesList.classList.add('fade-in');
    }

    checkBreakingNews(headlines) {
        const breakingNews = headlines.find(headline => {
            const title = headline.title.toLowerCase();
            return this.breakingNewsKeywords.some(keyword => title.includes(keyword)) ||
                   (headline.priority && headline.priority >= 9);
        });

        if (breakingNews && this.shouldShowBreaking(breakingNews)) {
            this.showBreakingNews(breakingNews);
        }
    }

    shouldShowBreaking(headline) {

        if (this.contentMode === 'custom_only' && headline.isCustom) {
            return false;
        }
        
        const lastBreaking = localStorage.getItem('lastBreakingNews');
        const currentBreaking = headline.title;
        
        if (lastBreaking === currentBreaking) {
            return false;
        }
        
        localStorage.setItem('lastBreakingNews', currentBreaking);
        return true;
    }

    showBreakingNews(headline) {
        const breakingAlert = document.getElementById('breakingAlert');
        const breakingText = document.getElementById('breakingText');
        
        if (!breakingAlert || !breakingText) return;

        breakingText.textContent = headline.title;
        breakingAlert.style.display = 'block';
        breakingAlert.classList.add('fade-in');


        setTimeout(() => {
            breakingAlert.classList.add('fade-out');
            setTimeout(() => {
                breakingAlert.style.display = 'none';
                breakingAlert.classList.remove('fade-in', 'fade-out');
            }, 500);
        }, 10000);
    }

    getTimeAgo(dateString) {
        const now = new Date();
        const publishedDate = new Date(dateString);
        const diffInMinutes = Math.floor((now - publishedDate) / (1000 * 60));

        if (diffInMinutes < 1) return 'Just now';
        if (diffInMinutes < 60) return `${diffInMinutes}m ago`;
        
        const diffInHours = Math.floor(diffInMinutes / 60);
        if (diffInHours < 24) return `${diffInHours}h ago`;
        
        const diffInDays = Math.floor(diffInHours / 24);
        return `${diffInDays}d ago`;
    }

    truncateText(text, maxLength) {
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength).trim() + '...';
    }

    startAutoRefresh() {
        if (this.refreshInterval <= 0) {
            console.log('Auto-refresh disabled');
            return;
        }
        

        if (this.contentMode === 'custom_only') {
            console.log('Auto-refresh disabled for custom_only mode');
            return;
        }
        
        console.log(`Auto-refresh enabled: ${this.refreshInterval / 1000}s`);
        
        this.refreshTimer = setInterval(() => {
            console.log('Auto-refreshing headlines...');
            this.loadHeadlines();
        }, this.refreshInterval);
    }

    setupEventListeners() {

        window.addEventListener('message', (event) => {
            if (event.data.type === 'updateSettings') {
                this.handleSettingsUpdate(event.data.settings);
            } else if (event.data.type === 'refreshContent') {
                this.loadHeadlines();
            } else if (event.data.type === 'changeContentMode') {
                this.contentMode = event.data.mode;
                this.loadHeadlines();
            }
        });


        window.addEventListener('storage', (event) => {
            if (event.key === 'customHeadlines') {
                console.log('Custom headlines updated, refreshing...');
                this.loadHeadlines();
            }
        });


        document.addEventListener('keydown', (event) => {
            if (event.ctrlKey) {
                switch (event.key) {
                    case 'r':
                        event.preventDefault();
                        this.loadHeadlines();
                        break;
                    case '1':
                        event.preventDefault();
                        this.changeContentMode('auto');
                        break;
                    case '2':
                        event.preventDefault();
                        this.changeContentMode('manual');
                        break;
                    case '3':
                        event.preventDefault();
                        this.changeContentMode('custom_only');
                        break;
                }
            }
        });
    }

    handleSettingsUpdate(settings) {
        let needsRefresh = false;
        
        if (settings.filter !== this.currentFilter) {
            this.currentFilter = settings.filter;
            needsRefresh = true;
        }
        
        if (settings.limit !== this.maxHeadlines) {
            this.maxHeadlines = settings.limit;
            needsRefresh = true;
        }
        
        if (settings.content_mode !== this.contentMode) {
            this.contentMode = settings.content_mode;
            needsRefresh = true;
        }
        
        if (settings.refresh_rate * 1000 !== this.refreshInterval) {
            this.refreshInterval = settings.refresh_rate * 1000;
            this.restartAutoRefresh();
        }
        
        if (needsRefresh) {
            this.loadHeadlines();
        }
    }

    restartAutoRefresh() {
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer);
        }
        this.startAutoRefresh();
    }

    showError(message) {
        const tickerContent = document.getElementById('tickerContent');
        if (tickerContent) {
            tickerContent.innerHTML = `
                <div class="ticker-item">
                    <span class="ticker-label" style="background: #ff4757;">ERROR</span>
                    <span class="ticker-text">${message}</span>
                </div>
            `;
        }

        const headlinesList = document.getElementById('headlinesList');
        if (headlinesList) {
            headlinesList.innerHTML = `
                <div class="error-state">
                    <p style="color: #ff4757;">⚠️ ${message}</p>
                    <small>Content Mode: ${this.contentMode.toUpperCase()}</small>
                </div>
            `;
        }
    }


    changeFilter(filter) {
        this.currentFilter = filter;
        this.loadHeadlines();
    }

    changeContentMode(mode) {
        this.contentMode = mode;
        console.log(`Content mode changed to: ${mode}`);
        this.loadHeadlines();
    }

    setRefreshRate(seconds) {
        this.refreshInterval = seconds * 1000;
        this.restartAutoRefresh();
    }

    togglePanel() {
        const panel = document.getElementById('headlinesPanel');
        if (panel) {
            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
        }
    }

    toggleTicker() {
        const ticker = document.getElementById('newsTicker');
        if (ticker) {
            ticker.style.display = ticker.style.display === 'none' ? 'block' : 'none';
        }
    }


    getStatus() {
        return {
            contentMode: this.contentMode,
            filter: this.currentFilter,
            limit: this.maxHeadlines,
            refreshRate: this.refreshInterval / 1000,
            lastUpdate: this.lastUpdate,
            useCustomHeadlines: this.useCustomHeadlines
        };
    }

    forceRefresh() {
        console.log('Force refreshing headlines...');
        this.loadHeadlines();
    }
}


document.addEventListener('DOMContentLoaded', () => {
    window.streamOverlay = new StreamOverlay();
    

    window.debugOverlay = {
        getStatus: () => window.streamOverlay.getStatus(),
        refresh: () => window.streamOverlay.forceRefresh(),
        changeMode: (mode) => window.streamOverlay.changeContentMode(mode),
        changeFilter: (filter) => window.streamOverlay.changeFilter(filter),
        setRefreshRate: (seconds) => window.streamOverlay.setRefreshRate(seconds)
    };
    
    console.log('Stream Overlay initialized. Use window.debugOverlay for debugging.');
    console.log('Available debug commands:');
    console.log('- debugOverlay.getStatus() - Get current status');
    console.log('- debugOverlay.refresh() - Force refresh');
    console.log('- debugOverlay.changeMode("auto"|"manual"|"custom_only") - Change content mode');
    console.log('- debugOverlay.changeFilter("top"|"tech"|"business"|"science") - Change filter');
    console.log('- debugOverlay.setRefreshRate(seconds) - Change refresh rate');
});


window.changeNewsFilter = (filter) => {
    if (window.streamOverlay) {
        window.streamOverlay.changeFilter(filter);
    }
};

window.setNewsRefreshRate = (seconds) => {
    if (window.streamOverlay) {
        window.streamOverlay.setRefreshRate(seconds);
    }
};

window.toggleNewsPanel = () => {
    if (window.streamOverlay) {
        window.streamOverlay.togglePanel();
    }
};

window.toggleNewsTicker = () => {
    if (window.streamOverlay) {
        window.streamOverlay.toggleTicker();
    }
};

window.changeContentMode = (mode) => {
    if (window.streamOverlay) {
        window.streamOverlay.changeContentMode(mode);
    }
};


window.addEventListener('message', (event) => {
    if (event.origin !== window.location.origin) return;
    
    switch (event.data.type) {
        case 'ping':
            event.source.postMessage({
                type: 'pong',
                status: window.streamOverlay ? window.streamOverlay.getStatus() : null
            }, event.origin);
            break;
            
        case 'updateSettings':
            if (window.streamOverlay) {
                window.streamOverlay.handleSettingsUpdate(event.data.settings);
            }
            break;
            
        case 'refreshContent':
            if (window.streamOverlay) {
                window.streamOverlay.forceRefresh();
            }
            break;
    }
});