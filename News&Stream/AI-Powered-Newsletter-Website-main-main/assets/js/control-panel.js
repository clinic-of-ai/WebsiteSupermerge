document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('click', function(e) {
        if (e.target.tagName === 'BUTTON' && !e.target.type) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
        
        if (e.target.tagName === 'BUTTON' && e.target.closest('form')) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    });
    
    document.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        return false;
    });
});

class ControlPanel {
    constructor() {
        this.settings = {
            filter: 'top',
            limit: 5,
            refresh_rate: 30,
            content_mode: 'auto',
            theme: 'dark',
            font_size: 'medium',
            show_ticker: true,
            show_panel: true,
            show_breaking: true,
            show_sources: true,
            show_timestamps: true,
            ticker_position: 'bottom',
            panel_position: 'right'
        };
        this.customHeadlines = [];
        this.monologueSettings = {
            selected_headline: null,
            generated_monologue: '',
            image_position: 'top-right',
            show_image: true
        };
        this.selectedHeadlineForMonologue = null;
        this.currentMonologue = '';
        this.init();
    }

    init() {
        this.loadSettings();
        this.loadCustomHeadlines();
        this.loadMonologueSettings();
        this.updateHeadlineSlots();
        this.updatePreview();
        this.setupEventListeners();
        setTimeout(() => {
            this.updateHeadlineSlots();
            this.updatePreview();
            this.updateStatusIndicators();
        }, 100);
    }

    loadSettings() {
        fetch('api/get-settings.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.settings = { ...this.settings, ...data.settings };
                    this.updateUI();
                }
            })
            .catch(error => {
                console.log('Using default settings');
                this.updateUI();
            });
    }

    loadMonologueSettings() {
        fetch('api/get-monologue-settings.php')
            .then(response => response.json())
            .then(data => {
                if (data.success && data.monologue_settings) {
                    this.monologueSettings = { ...this.monologueSettings, ...data.monologue_settings };
                    this.selectedHeadlineForMonologue = this.monologueSettings.selected_headline;
                    this.currentMonologue = this.monologueSettings.generated_monologue;
                    this.updateMonologueUI();
                }
            })
            .catch(error => {
                console.log('No monologue settings found');
            });
    }

    updateMonologueUI() {
        if (this.selectedHeadlineForMonologue) {
            const selectedContainer = document.getElementById('selectedHeadlineContainer');
            if (selectedContainer) {
                selectedContainer.innerHTML = `
                    <div class="selected-headline">
                        <div class="headline-title">${this.selectedHeadlineForMonologue.title}</div>
                        <div class="headline-meta">
                            <span class="headline-source">${this.selectedHeadlineForMonologue.source?.name || this.selectedHeadlineForMonologue.source}</span>
                            <span>${new Date(this.selectedHeadlineForMonologue.publishedAt).toLocaleDateString()}</span>
                        </div>
                        ${this.selectedHeadlineForMonologue.urlToImage ? `<img src="${this.selectedHeadlineForMonologue.urlToImage}" alt="News image" class="selected-headline-image">` : ''}
                    </div>
                `;
                selectedContainer.classList.remove('hidden');
            }
        }

        if (this.currentMonologue) {
            const monologueTextarea = document.getElementById('generatedMonologue');
            if (monologueTextarea) {
                monologueTextarea.value = this.currentMonologue;
            }
        }


        const imagePositionSelect = document.getElementById('imagePosition');
        if (imagePositionSelect) {
            imagePositionSelect.value = this.monologueSettings.image_position;
        }


        const showImageCheckbox = document.getElementById('showImage');
        if (showImageCheckbox) {
            showImageCheckbox.checked = this.monologueSettings.show_image;
        }
    }

    saveSettings() {
        fetch('api/save-settings.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                settings: this.settings,
                custom_headlines: this.customHeadlines
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showFeedback('Settings saved successfully!', 'success');
                this.notifyOverlay();
            } else {
                this.showFeedback('Failed to save settings: ' + data.error, 'error');
            }
        })
        .catch(error => {
            this.showFeedback('Error saving settings: ' + error.message, 'error');
        });
    }

    async saveMonologueSettings() {
        const formData = new FormData();
        formData.append('action', 'save_monologue_settings');
        formData.append('selected_headline', JSON.stringify(this.monologueSettings.selected_headline));
        formData.append('generated_monologue', this.monologueSettings.generated_monologue);
        formData.append('image_position', this.monologueSettings.image_position);
        formData.append('show_image', this.monologueSettings.show_image);
        
        try {
            const response = await fetch('control.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.showFeedback('Monologue settings saved!', 'success');
                this.notifyOverlay();
            } else {
                this.showFeedback('Failed to save monologue settings: ' + data.error, 'error');
            }
        } catch (error) {
            this.showFeedback('Error saving monologue settings: ' + error.message, 'error');
        }
    }

    updateUI() {
        Object.keys(this.settings).forEach(key => {
            const element = document.getElementById(key) || document.querySelector(`[name="${key}"]`);
            if (element) {
                if (element.type === 'checkbox') {
                    element.checked = this.settings[key];
                } else if (element.type === 'range') {
                    element.value = this.settings[key];
                    this.updateRangeDisplay(key, this.settings[key]);
                } else {
                    element.value = this.settings[key];
                }
            }
        });

        document.querySelectorAll('.mode-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.mode === this.settings.content_mode);
        });

        this.updateModeDescription();
        this.updateModeSettings(this.settings.content_mode);
    }

    setContentMode(mode) {
        console.log('Setting content mode to:', mode);
        this.settings.content_mode = mode;
        
        document.querySelectorAll('.mode-btn').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.mode === mode) {
                btn.classList.add('active');
            }
        });

        this.updateModeDescription();
        this.updateModeSettings(mode);
        this.updateHeadlineSlots();
        this.updateStatusIndicators();
        this.saveSettings();
    }

    updateModeSettings(mode) {

        const autoSettings = document.getElementById('autoModeSettings');
        const manualSettings = document.getElementById('manualModeSettings');
        const aiSettings = document.getElementById('aiMonologueSettings');

        if (autoSettings) autoSettings.classList.add('hidden');
        if (manualSettings) manualSettings.classList.add('hidden');
        if (aiSettings) aiSettings.classList.add('hidden');


        switch(mode) {
            case 'auto':
                if (autoSettings) autoSettings.classList.remove('hidden');
                break;
            case 'manual':
            case 'custom_only':
                if (manualSettings) manualSettings.classList.remove('hidden');
                break;
            case 'ai_monologue':
                if (aiSettings) aiSettings.classList.remove('hidden');
                this.testOpenAIConnection();
                break;
        }
    }

    updateStatusIndicators() {
        const overlayStatus = document.getElementById('overlay-status');
        if (overlayStatus) {
            const overlayWindow = window.open('', 'overlay');
            if (overlayWindow && !overlayWindow.closed) {
                overlayStatus.className = 'status-indicator success';
                overlayStatus.innerHTML = '<div class="status-dot"></div>Overlay Connected';
            } else {
                overlayStatus.className = 'status-indicator warning';
                overlayStatus.innerHTML = '<div class="status-dot"></div>Overlay Disconnected';
            }
        }

        const modeStatus = document.getElementById('mode-status');
        if (modeStatus) {
            const modeText = this.settings.content_mode.charAt(0).toUpperCase() + this.settings.content_mode.slice(1).replace('_', ' ');
            modeStatus.className = 'status-indicator success';
            modeStatus.innerHTML = `<div class="status-dot"></div>Mode: ${modeText}`;
        }

        const customStatus = document.getElementById('custom-status');
        if (customStatus) {
            const count = this.customHeadlines.filter(h => h && h.title).length;
            customStatus.className = count > 0 ? 'status-indicator success' : 'status-indicator warning';
            customStatus.innerHTML = `<div class="status-dot"></div>${count} Custom Headlines`;
        }


        if (this.settings.content_mode === 'ai_monologue') {
            this.testOpenAIConnection();
        }
    }

    async testOpenAIConnection() {
        try {
            const formData = new FormData();
            formData.append('action', 'test_openai');
            
            const response = await fetch('control.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            const statusElement = document.getElementById('openai-status');
            if (statusElement) {
                if (data.success) {
                    statusElement.className = 'status-indicator success';
                    statusElement.innerHTML = '<div class="status-dot"></div>OpenAI Connected';
                } else {
                    statusElement.className = 'status-indicator error';
                    statusElement.innerHTML = '<div class="status-dot"></div>OpenAI Error';
                }
            }
            
            return data.success;
        } catch (error) {
            console.error('OpenAI test error:', error);
            const statusElement = document.getElementById('openai-status');
            if (statusElement) {
                statusElement.className = 'status-indicator error';
                statusElement.innerHTML = '<div class="status-dot"></div>OpenAI Offline';
            }
            return false;
        }
    }

    updateModeDescription() {
        document.querySelectorAll('.mode-description').forEach(desc => {
            desc.classList.add('hidden');
        });

        const currentDesc = document.getElementById(`${this.settings.content_mode.replace('_', '-')}-description`);
        if (currentDesc) {
            currentDesc.classList.remove('hidden');
        }
    }

    updateHeadlineSlots() {
        const slotsContainer = document.getElementById('headline-slots');
        if (!slotsContainer) return;

        const limit = parseInt(this.settings.limit);
        slotsContainer.innerHTML = '';

        for (let i = 0; i < limit; i++) {
            const slot = this.createHeadlineSlot(i);
            slotsContainer.appendChild(slot);
        }
    }

    createHeadlineSlot(index) {
        const headline = this.customHeadlines[index] || {};
        const isEmpty = !headline.title;

        const slot = document.createElement('div');
        slot.className = `headline-slot ${isEmpty ? 'empty' : 'filled'}`;
        slot.innerHTML = `
            <div class="slot-header">
                <span class="slot-number">${index + 1}</span>
                <div class="slot-actions">
                    ${!isEmpty ? `<button class="slot-btn danger" onclick="controlPanel.clearSlot(${index})">Clear</button>` : ''}
                    <button class="slot-btn" onclick="controlPanel.searchForSlot(${index})">Search</button>
                </div>
            </div>
            <div class="slot-content">
                <input type="text" placeholder="Headline title..." 
                       value="${headline.title || ''}" 
                       onchange="controlPanel.updateSlot(${index}, 'title', this.value)">
                <input type="text" placeholder="Source name..." 
                       value="${headline.source || ''}" 
                       onchange="controlPanel.updateSlot(${index}, 'source', this.value)">
                <input type="url" placeholder="Article URL (optional)..." 
                       value="${headline.url || ''}" 
                       onchange="controlPanel.updateSlot(${index}, 'url', this.value)">
                <input type="url" placeholder="Image URL (optional)..." 
                       value="${headline.image || ''}" 
                       onchange="controlPanel.updateSlot(${index}, 'image', this.value)">
            </div>
            ${!isEmpty ? this.createSlotPreview(headline) : ''}
        `;

        return slot;
    }

    createSlotPreview(headline) {
        return `
            <div class="slot-preview">
                <div class="preview-title">${headline.title}</div>
                <div class="preview-meta">
                    <span class="preview-source">${headline.source}</span>
                    <span>Custom</span>
                </div>
            </div>
        `;
    }

    updateSlot(index, field, value) {
        if (!this.customHeadlines[index]) {
            this.customHeadlines[index] = {
                title: '',
                source: '',
                url: '',
                image: '',
                publishedAt: new Date().toISOString()
            };
        }

        this.customHeadlines[index][field] = value;

        clearTimeout(this.saveTimeout);
        this.saveTimeout = setTimeout(() => {
            this.saveSettings();
            this.updateHeadlineSlots();
            this.updatePreview();
        }, 1000);
    }

    clearSlot(index) {
        if (confirm('Are you sure you want to clear this headline?')) {
            delete this.customHeadlines[index];
            this.updateHeadlineSlots();
            this.saveSettings();
            this.updatePreview();
        }
    }

    clearAllSlots() {
        if (confirm('Are you sure you want to clear all custom headlines?')) {
            this.customHeadlines = [];
            this.updateHeadlineSlots();
            this.saveSettings();
            this.updatePreview();
        }
    }

    searchForSlot(slotIndex) {
        this.currentSlotIndex = slotIndex;
        const searchSection = document.getElementById('search-section');
        if (searchSection) {
            searchSection.scrollIntoView({ behavior: 'smooth' });
            document.getElementById('search-input').focus();
        }
    }

    searchNews() {
        const query = document.getElementById('search-input').value.trim();
        if (!query) return;

        const resultsContainer = document.getElementById('search-results');
        resultsContainer.innerHTML = '<div class="loading-overlay"><div class="loading-spinner"></div></div>';
        resultsContainer.classList.remove('hidden');

        fetch(`api/headlines.php?q=${encodeURIComponent(query)}&limit=10`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.headlines) {
                    this.displaySearchResults(data.headlines);
                } else {
                    resultsContainer.innerHTML = '<div class="empty-state"><p>No results found</p></div>';
                }
            })
            .catch(error => {
                resultsContainer.innerHTML = '<div class="error-state"><p>Search failed: ' + error.message + '</p></div>';
            });
    }

    displaySearchResults(headlines) {
        const resultsContainer = document.getElementById('search-results');
        
        if (this.settings.content_mode === 'ai_monologue') {

            const resultsHTML = headlines.map(headline => `
                <div class="search-item ai-search-item" onclick="controlPanel.selectHeadlineForMonologue(${JSON.stringify(headline).replace(/"/g, '&quot;')})">
                    <div class="search-title">${headline.title}</div>
                    <div class="search-meta">
                        <span>${headline.source?.name || headline.source}</span>
                        <span>${new Date(headline.publishedAt).toLocaleDateString()}</span>
                    </div>
                    ${headline.urlToImage ? `<div class="search-image-preview"><img src="${headline.urlToImage}" alt="News image"></div>` : ''}
                    <div class="ai-select-indicator">Click to select for AI monologue</div>
                </div>
            `).join('');
            
            resultsContainer.innerHTML = resultsHTML;
        } else {

            const resultsHTML = headlines.map(headline => `
                <div class="search-item" onclick="controlPanel.selectSearchResult(${JSON.stringify(headline).replace(/"/g, '&quot;')})">
                    <div class="search-title">${headline.title}</div>
                    <div class="search-meta">
                        <span>${headline.source?.name || headline.source}</span>
                        <span>${new Date(headline.publishedAt).toLocaleDateString()}</span>
                    </div>
                </div>
            `).join('');

            resultsContainer.innerHTML = resultsHTML;
        }
    }

    selectSearchResult(headline) {
        if (this.currentSlotIndex !== undefined) {
            this.customHeadlines[this.currentSlotIndex] = {
                title: headline.title,
                source: headline.source?.name || headline.source,
                url: headline.url,
                image: headline.urlToImage || headline.image,
                publishedAt: headline.publishedAt
            };

            this.updateHeadlineSlots();
            this.saveSettings();
            this.updatePreview();

            document.getElementById('search-results').classList.add('hidden');
            document.getElementById('search-input').value = '';
            this.currentSlotIndex = undefined;
        }
    }


    selectHeadlineForMonologue(headline) {
        this.selectedHeadlineForMonologue = headline;
        this.monologueSettings.selected_headline = headline;
        

        const selectedContainer = document.getElementById('selectedHeadlineContainer');
        if (selectedContainer) {
            selectedContainer.innerHTML = `
                <div class="selected-headline">
                    <div class="headline-title">${headline.title}</div>
                    <div class="headline-meta">
                        <span class="headline-source">${headline.source?.name || headline.source}</span>
                        <span>${new Date(headline.publishedAt).toLocaleDateString()}</span>
                    </div>
                    ${headline.urlToImage ? `<img src="${headline.urlToImage}" alt="News image" class="selected-headline-image">` : ''}
                </div>
            `;
            selectedContainer.classList.remove('hidden');
        }


        const generateBtn = document.getElementById('generateMonologueBtn');
        if (generateBtn) {
            generateBtn.disabled = false;
        }


        document.getElementById('search-results').classList.add('hidden');
        document.getElementById('search-input').value = '';


        this.saveMonologueSettings();
    }

    async generateMonologue() {
        if (!this.selectedHeadlineForMonologue) {
            this.showFeedback('Please select a headline first', 'error');
            return;
        }
        
        const spinner = document.getElementById('monologueSpinner');
        const generateBtn = document.getElementById('generateMonologueBtn');
        const monologueTextarea = document.getElementById('generatedMonologue');
        
        spinner?.classList.remove('hidden');
        if (generateBtn) generateBtn.disabled = true;
        if (monologueTextarea) {
            monologueTextarea.value = 'Generating monologue...';
            monologueTextarea.style.color = '#B0B8C0';
        }
        
        try {
            const formData = new FormData();
            formData.append('action', 'generate_monologue');
            formData.append('headline', this.selectedHeadlineForMonologue.title);
            formData.append('context', this.selectedHeadlineForMonologue.description || '');
            
            const response = await fetch('control.php', {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.currentMonologue = data.monologue;
                this.monologueSettings.generated_monologue = this.currentMonologue;
                
                if (monologueTextarea) {
                    monologueTextarea.value = this.currentMonologue;
                    monologueTextarea.style.color = '#F1F1F1';
                }
                

                if (data.usage) {
                    console.log('OpenAI Usage:', data.usage);
                }
                
                this.showFeedback('Monologue generated successfully!', 'success');
                this.saveMonologueSettings();
                this.updatePreview();
            } else {
                throw new Error(data.error || 'Failed to generate monologue');
            }
        } catch (error) {
            console.error('Generate error:', error);
            if (monologueTextarea) {
                monologueTextarea.value = '';
                monologueTextarea.style.color = '#e74c3c';
            }
            this.showFeedback('Failed to generate monologue: ' + error.message, 'error');
        } finally {
            spinner?.classList.add('hidden');
            if (generateBtn) generateBtn.disabled = false;
        }
    }

    copyMonologueToClipboard() {
        if (this.currentMonologue) {
            navigator.clipboard.writeText(this.currentMonologue).then(() => {
                this.showFeedback('Monologue copied to clipboard!', 'success');
            }).catch(err => {
                console.error('Failed to copy monologue: ', err);
                this.showFeedback('Failed to copy monologue', 'error');
            });
        } else {
            this.showFeedback('No monologue to copy', 'error');
        }
    }

    updateImagePosition(position) {
        this.monologueSettings.image_position = position;
        this.saveMonologueSettings();
        this.updatePreview();
    }

    toggleShowImage(show) {
        this.monologueSettings.show_image = show;
        this.saveMonologueSettings();
        this.updatePreview();
    }

    updatePreview() {
        const previewContainer = document.getElementById('preview-content');
        if (!previewContainer) return;

        previewContainer.innerHTML = '<div class="loading-overlay"><div class="loading-spinner"></div></div>';

        let apiUrl = `api/stream-data.php?mode=${this.settings.content_mode}&filter=${this.settings.filter}&limit=${this.settings.limit}`;
        
        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.displayPreview(data.headlines, data.custom_count, data.api_count);
                } else {
                    previewContainer.innerHTML = '<div class="error-state"><p>Preview failed: ' + data.error + '</p></div>';
                }
            })
            .catch(error => {
                previewContainer.innerHTML = '<div class="error-state"><p>Preview error: ' + error.message + '</p></div>';
            });
    }

    displayPreview(headlines, customCount, apiCount) {
        const previewContainer = document.getElementById('preview-content');
        
        if (this.settings.content_mode === 'ai_monologue') {

            let previewHTML = '';
            
            if (this.selectedHeadlineForMonologue) {
                previewHTML = `
                    <div class="ai-preview-item">
                        <div class="ai-preview-header">
                            <span class="ai-mode-indicator">🤖 AI MONOLOGUE MODE</span>
                        </div>
                        <div class="ai-preview-headline">
                            <div class="preview-headline">${this.selectedHeadlineForMonologue.title}</div>
                            <div class="preview-source-meta">
                                <span>${this.selectedHeadlineForMonologue.source?.name || this.selectedHeadlineForMonologue.source}</span>
                                <span>AI Generated</span>
                            </div>
                            ${this.selectedHeadlineForMonologue.urlToImage && this.monologueSettings.show_image ? 
                                `<div class="preview-image-container">
                                    <img src="${this.selectedHeadlineForMonologue.urlToImage}" alt="News image" class="preview-image">
                                    <span class="image-position-indicator">Position: ${this.monologueSettings.image_position}</span>
                                </div>` : ''
                            }
                        </div>
                        ${this.currentMonologue ? 
                            `<div class="monologue-preview">
                                <div class="monologue-indicator">📝 Monologue Ready</div>
                                <div class="monologue-excerpt">${this.currentMonologue.substring(0, 150)}...</div>
                            </div>` : 
                            `<div class="monologue-preview">
                                <div class="monologue-indicator warning">⚠️ No monologue generated</div>
                            </div>`
                        }
                    </div>
                `;
            } else {
                previewHTML = `
                    <div class="ai-preview-item empty">
                        <div class="ai-preview-header">
                            <span class="ai-mode-indicator">🤖 AI MONOLOGUE MODE</span>
                        </div>
                        <div class="empty-state">
                            <p>No headline selected</p>
                            <small>Search and select a headline to generate a monologue</small>
                        </div>
                    </div>
                `;
            }
            
            previewContainer.innerHTML = previewHTML;
        } else {

            if (headlines.length === 0) {
                previewContainer.innerHTML = '<div class="empty-state"><p>No headlines to preview</p></div>';
                return;
            }

            const previewHTML = headlines.map((headline, index) => `
                <div class="preview-item ${headline.isCustom ? 'custom' : ''}">
                    <div class="preview-number ${headline.isCustom ? 'custom' : ''}">${index + 1}</div>
                    <div class="preview-details">
                        <div class="preview-headline">${headline.title}</div>
                        <div class="preview-source-meta">
                            <span>${headline.source}</span>
                            <span>${headline.isCustom ? 'Custom' : 'API'}</span>
                        </div>
                    </div>
                </div>
            `).join('');

            previewContainer.innerHTML = previewHTML;
        }


        const statusText = this.settings.content_mode === 'ai_monologue' ? 
            'AI Monologue Mode Active' : 
            `${headlines.length} total headlines (${customCount} custom, ${apiCount} API)`;
        const statusElement = document.getElementById('preview-status');
        if (statusElement) {
            statusElement.textContent = statusText;
        }
    }

    updateRangeDisplay(key, value) {
        const display = document.getElementById(`${key}-value`);
        if (display) {
            let displayValue = value;
            if (key === 'refresh_rate') {
                displayValue = value + 's';
            } else if (key === 'limit') {
                displayValue = value + ' headlines';
            }
            display.textContent = displayValue;
        }
    }

    setupEventListeners() {

        document.querySelectorAll('input[type="range"]').forEach(input => {
            input.addEventListener('input', (e) => {
                const key = e.target.id || e.target.name;
                const value = parseInt(e.target.value);
                this.settings[key] = value;
                this.updateRangeDisplay(key, value);
            });

            input.addEventListener('change', () => {
                this.saveSettings();
                if (input.id === 'limit') {
                    this.updateHeadlineSlots();
                }
                this.updatePreview();
            });
        });


        document.querySelectorAll('input[type="checkbox"], select').forEach(input => {
            input.addEventListener('change', (e) => {
                const key = e.target.id || e.target.name;
                const value = e.target.type === 'checkbox' ? e.target.checked : e.target.value;
                
                if (key === 'imagePosition') {
                    this.updateImagePosition(value);
                } else if (key === 'showImage') {
                    this.toggleShowImage(value);
                } else {
                    this.settings[key] = value;
                    this.saveSettings();
                    this.updatePreview();
                }
            });
        });


        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.searchNews();
                }
            });
        }


        const monologueTextarea = document.getElementById('generatedMonologue');
        if (monologueTextarea) {
            monologueTextarea.addEventListener('input', (e) => {
                this.currentMonologue = e.target.value;
                this.monologueSettings.generated_monologue = e.target.value;
                
                clearTimeout(this.monologueTimeout);
                this.monologueTimeout = setTimeout(() => {
                    this.saveMonologueSettings();
                }, 1000);
            });
        }


        const advancedHeader = document.querySelector('.advanced-header');
        if (advancedHeader) {
            advancedHeader.addEventListener('click', () => {
                const content = document.querySelector('.advanced-content');
                const toggle = document.querySelector('.advanced-toggle');
                
                content.classList.toggle('expanded');
                toggle.classList.toggle('expanded');
            });
        }
    }

    notifyOverlay() {
        const overlayWindow = window.open('', 'overlay');
        if (overlayWindow && !overlayWindow.closed) {
            overlayWindow.postMessage({
                type: 'updateSettings',
                settings: this.settings,
                monologue_settings: this.monologueSettings
            }, window.location.origin);
        }
    }

    showFeedback(message, type = 'success') {
        const existing = document.querySelector('.feedback-message');
        if (existing) existing.remove();

        const feedback = document.createElement('div');
        feedback.className = `feedback-message ${type}`;
        feedback.textContent = message;
        document.body.appendChild(feedback);

        setTimeout(() => {
            if (feedback.parentElement) {
                feedback.remove();
            }
        }, 3000);
    }

    loadCustomHeadlines() {
        fetch('api/get-custom-headlines.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    this.customHeadlines = data.headlines || [];
                    this.updateHeadlineSlots();
                    this.updateStatusIndicators();
                } else {
                    console.warn('Failed to load custom headlines:', data.error);
                    this.customHeadlines = [];
                }
            })
            .catch(error => {
                console.warn('No custom headlines found or error loading:', error.message);
                this.customHeadlines = [];
                this.updateHeadlineSlots();
            });
    }

    exportSettings() {
        const exportData = {
            settings: this.settings,
            custom_headlines: this.customHeadlines,
            monologue_settings: this.monologueSettings,
            exported_at: new Date().toISOString(),
            version: '1.0'
        };

        const blob = new Blob([JSON.stringify(exportData, null, 2)], {
            type: 'application/json'
        });

        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `news-overlay-settings-${new Date().toISOString().split('T')[0]}.json`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);

        this.showFeedback('Settings exported successfully!', 'success');
    }

    importSettings(event) {
        const file = event.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (e) => {
            try {
                const importData = JSON.parse(e.target.result);
                
                if (importData.settings) {
                    this.settings = { ...this.settings, ...importData.settings };
                }
                
                if (importData.custom_headlines) {
                    this.customHeadlines = importData.custom_headlines;
                }

                if (importData.monologue_settings) {
                    this.monologueSettings = { ...this.monologueSettings, ...importData.monologue_settings };
                    this.selectedHeadlineForMonologue = this.monologueSettings.selected_headline;
                    this.currentMonologue = this.monologueSettings.generated_monologue;
                }

                this.updateUI();
                this.updateMonologueUI();
                this.updateHeadlineSlots();
                this.saveSettings();
                this.saveMonologueSettings();
                this.updatePreview();

                this.showFeedback('Settings imported successfully!', 'success');
            } catch (error) {
                this.showFeedback('Failed to import settings: Invalid file format', 'error');
            }
        };

        reader.readAsText(file);
        event.target.value = '';
    }

    openOverlay() {
        const params = new URLSearchParams({
            filter: this.settings.filter,
            limit: this.settings.limit,
            refresh_rate: this.settings.refresh_rate,
            content_mode: this.settings.content_mode,
            theme: this.settings.theme
        });

        const overlayUrl = `stream-overlay.php?${params.toString()}`;
        const overlayWindow = window.open(overlayUrl, 'overlay', 'width=1920,height=1080,scrollbars=no,resizable=yes');
        
        if (overlayWindow) {
            this.showFeedback('Overlay window opened!', 'success');
            setTimeout(() => {
                this.updateStatusIndicators();
            }, 1000);
        } else {
            this.showFeedback('Failed to open overlay. Please check popup blocker.', 'error');
        }
    }

    resetSettings() {
        if (confirm('Are you sure you want to reset all settings to defaults? This cannot be undone.')) {
            this.settings = {
                filter: 'top',
                limit: 5,
                refresh_rate: 30,
                content_mode: 'auto',
                theme: 'dark',
                font_size: 'medium',
                show_ticker: true,
                show_panel: true,
                show_breaking: true,
                show_sources: true,
                show_timestamps: true,
                ticker_position: 'bottom',
                panel_position: 'right'
            };
            this.customHeadlines = [];
            this.monologueSettings = {
                selected_headline: null,
                generated_monologue: '',
                image_position: 'top-right',
                show_image: true
            };
            this.selectedHeadlineForMonologue = null;
            this.currentMonologue = '';
            
            this.updateUI();
            this.updateMonologueUI();
            this.updateHeadlineSlots();
            this.saveSettings();
            this.saveMonologueSettings();
            this.updatePreview();
            
            this.showFeedback('Settings reset to defaults!', 'success');
        }
    }

    testOverlay() {
        const testHeadlines = [
            {
                title: 'Test Breaking News Alert',
                source: 'TEST',
                publishedAt: new Date().toISOString(),
                priority: 10,
                isCustom: false
            }
        ];

        const overlayWindow = window.open('', 'overlay');
        if (overlayWindow && !overlayWindow.closed) {
            overlayWindow.postMessage({
                type: 'testData',
                headlines: testHeadlines
            }, window.location.origin);
            
            this.showFeedback('Test data sent to overlay!', 'success');
        } else {
            this.showFeedback('Overlay window not found. Please open overlay first.', 'error');
        }
    }
}


let controlPanel;


function generateMonologue() {
    if (controlPanel) {
        controlPanel.generateMonologue();
    }
}

function copyMonologue() {
    if (controlPanel) {
        controlPanel.copyMonologueToClipboard();
    }
}

function selectHeadlineForMonologue(headline) {
    if (controlPanel) {
        controlPanel.selectHeadlineForMonologue(headline);
    }
}


function setContentMode(mode) {
    if (controlPanel) {
        controlPanel.setContentMode(mode);
    }
}

function updateStatusIndicators() {
    if (controlPanel) {
        controlPanel.updateStatusIndicators();
    }
}

function saveSettings() {
    if (controlPanel) {
        controlPanel.saveSettings();
    }
}

function updateHeadlineSlots() {
    if (controlPanel) {
        controlPanel.updateHeadlineSlots();
    }
}

function searchNews() {
    if (controlPanel) {
        controlPanel.searchNews();
    }
}

function clearAllSlots() {
    if (controlPanel) {
        controlPanel.clearAllSlots();
    }
}

function updatePreview() {
    if (controlPanel) {
        controlPanel.updatePreview();
    }
}

function exportSettings() {
    if (controlPanel) {
        controlPanel.exportSettings();
    }
}

function importSettings(event) {
    if (controlPanel) {
        controlPanel.importSettings(event);
    }
}

function openOverlay() {
    if (controlPanel) {
        controlPanel.openOverlay();
    }
}

function resetSettings() {
    if (controlPanel) {
        controlPanel.resetSettings();
    }
}

function testOverlay() {
    if (controlPanel) {
        controlPanel.testOverlay();
    }
}


document.addEventListener('DOMContentLoaded', function() {
    controlPanel = new ControlPanel();
    

    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey || e.metaKey) {
            switch (e.key) {
                case 's':
                    e.preventDefault();
                    saveSettings();
                    break;
                case 'o':
                    e.preventDefault();
                    openOverlay();
                    break;
                case 'r':
                    e.preventDefault();
                    updatePreview();
                    break;
                case 'e':
                    e.preventDefault();
                    exportSettings();
                    break;
                case 'g':
                    e.preventDefault();
                    if (controlPanel.settings.content_mode === 'ai_monologue') {
                        generateMonologue();
                    }
                    break;
                case 'c':
                    e.preventDefault();
                    if (controlPanel.settings.content_mode === 'ai_monologue') {
                        copyMonologue();
                    }
                    break;
            }
        }
    });

    console.log('Control Panel initialized');
    console.log('Keyboard shortcuts:');
    console.log('- Ctrl+S: Save settings');
    console.log('- Ctrl+O: Open overlay');
    console.log('- Ctrl+R: Refresh preview');
    console.log('- Ctrl+E: Export settings');
    console.log('- Ctrl+G: Generate monologue (AI mode)');
    console.log('- Ctrl+C: Copy monologue (AI mode)');
});
