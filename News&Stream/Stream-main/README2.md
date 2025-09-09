
# AI-Powered-Newsletter-Website

A web platform built with PHP and JavaScript that uses OpenAI to generate monologues based on current events. It retrieves real-time news articles, images, and headlines from the GNews API to deliver up-to-date content for newsletters and summaries.
---

## Only this readme will stay until i got the payment icba to publish without getting paid (its been over a week.)

### **PREVIEW WEBSITES**

- https://zygnalbot.com/aaa/stream-overlay.php
- https://zygnalbot.com/aaa/control.php
- https://zygnalbot.com/aaa/index.php

---
## explanation of all files below 

```








```
---
# NewsLetter API

## Core Files

### control.php
the main control panel interface for managing your stream overlay. handles all the settings, custom headlines, and ai monologue generation

**features:**
- content mode switching (auto/manual/custom_only/ai_monologue)
- real-time news search and selection
- ai monologue generation with openai integration
- custom headline management with drag-drop interface
- live preview of overlay settings
- theme and layout customization

**post actions:**
- `save_settings` - saves overlay config and mode-specific settings
- `save_custom_headlines` - manages your custom news entries
- `search_news` - searches gnews api for articles to add
- `generate_monologue` - creates ai commentary for selected headlines
- `save_monologue_settings` - saves ai monologue styling and content
- `reset_settings` - clears all data back to defaults

works with stream-overlay.php to provide live preview and settings sync

### stream-overlay.php  
the actual overlay that goes into obs/streaming software. displays news based on your control panel settings

**display modes:**
- **auto mode**: shows api news only, ignores custom headlines
- **manual mode**: shows custom headlines first, fills remaining with api news
- **custom_only mode**: only displays your custom headlines
- **ai_monologue mode**: shows selected headline with generated ai commentary

**features:**
- news ticker with scrolling animation
- headlines panel with live indicators
- breaking news alerts with keyword detection
- ai monologue display with customizable styling
- theme support (dark/light/gaming/minimal)
- auto-refresh functionality
- watermark and mode indicators (water mark can be deleted)

pulls data from session and integrates with NewsAPI.php for live content

## JavaScript Components

### assets/js/control-panel.js
handles all the interactive functionality for the control panel interface

**key functions:**
- `setContentMode(mode)` - switches between content modes and updates ui
- `searchNews()` - searches gnews api and displays results
- `searchNewsForMonologue()` - specialized search for ai monologue mode
- `generateMonologue()` - calls openai api to create commentary
- `saveSettings()` - persists all settings to backend
- `updateHeadlineSlots()` - manages custom headline slots interface
- `updatePreview()` - refreshes the live overlay preview
- `selectHeadlineForMonologue()` - picks headlines for ai commentary mode
- `testOpenAIConnection()` - validates openai api connectivity  
- `exportSettings()` / `importSettings()` - backup and restore configuration
- `openOverlay()` - launches overlay window for streaming software
- `copyMonologueToClipboard()` - copies generated ai content
- keyboard shortcuts for common actions (save, generate, export)

**integration points:**
- communicates with control.php via fetch api
- updates stream-overlay.php preview iframe
- manages session storage for settings persistence
- handles real-time ui updates and validation

### assets/js/stream-overlay.js
client-side logic for the actual streaming overlay (lines 1-486 shown)

**StreamOverlay class features:**
- `loadSettings()` - reads url params and initializes overlay config
- `loadHeadlines()` - fetches news data based on content mode
- `updateTicker()` - manages scrolling news ticker display
- `updateHeadlinesPanel()` - populates headlines panel with formatted content
- `checkBreakingNews()` - detects and displays breaking news alerts
- `startAutoRefresh()` - handles automatic content updates

**content mode handling:**
- **auto**: fetches from `api/stream-data.php?mode=auto`
- **manual**: fetches from `api/stream-data.php?mode=manual` 
- **custom_only**: fetches from `api/stream-data.php?mode=custom_only`

**debug interface:**
```javascript
window.debugOverlay = {
  getStatus: () => current overlay status,
  refresh: () => force content refresh,
  changeMode: (mode) => switch content mode,
  changeFilter: (filter) => change news category,
  setRefreshRate: (seconds) => adjust auto-refresh timing
}
```

### assets/js/main.js
main application javascript for the news interface and user interactions

handles:
- smooth scrolling navigation and search functionality
- news card animations with intersection observer
- auto-refresh system with update notifications
- headline export tools for streaming integration
- keyboard shortcuts and accessibility features
- parallax effects and ui enhancements
- cross-component utilities and event management

## API Endpoints Overview

the system works with these main flows:
- **settings management**: get-settings.php → save-settings.php 
- **news fetching**: headlines.php → check-updates.php
- **streaming integration**: stream-data.php (uses everything)
- **custom content**: get-custom-headlines.php → save-settings.php

### api/check-updates.php
checks for new articles since your last fetch. useful for live update notifications

**params:**
- `filter` - news category (top/tech/business/science) 
- `lastCheck` - iso timestamp of last check

**returns:**
```json
{
  "hasUpdates": true,
  "newCount": 5,
  "totalArticles": 20,
  "filter": "tech"
}
```

works with headlines.php - use same filter param to check if theres new stuff before fetching

### api/get-custom-headlines.php
retrieves your saved custom headlines from session/cache

**no params needed**

**returns:**
```json
{
  "headlines": [
    {
      "title": "your custom headline",
      "source": "custom source",
      "url": "link"
    }
  ],
  "count": 1
}
```

pairs with save-settings.php to manage custom content

### api/get-settings.php  
gets all your overlay configuration and custom headlines in one call

**returns:**
```json
{
  "settings": {
    "filter": "tech",
    "limit": 5,
    "content_mode": "auto"
  },
  "custom_headlines": []
}
```

use this to initialize your overlay/frontend with current config

### api/headlines.php
fetches formatted news headlines from gnews api

**params:**
- `filter` - category (top/tech/business/science)
- `limit` - max articles (1-50)

**returns:**
```json
{
  "headlines": [
    {
      "title": "headline text",
      "source": "BBC",
      "image": "image_url",
      "publishedAt": "2025-01-01T12:00:00Z",
      "url": "article_url"
    }
  ],
  "count": 5
}
```

this is the basic news fetcher - stream-data.php uses this internally but adds more features

### api/save-settings.php
POST endpoint to save overlay settings and custom headlines

**method:** POST  
**content-type:** application/json

**body:**
```json
{
  "settings": {
    "filter": "tech",
    "limit": 5,
    "content_mode": "manual"
  },
  "custom_headlines": [
    {
      "title": "my custom news",
      "source": "me",
      "url": "#"
    }
  ]
}
```

saves to both session and cache file. other endpoints will pick up changes immediately

### api/stream-data.php
the main endpoint for streaming overlays - combines everything into one smart feed

**params:**
- `filter` - news category 
- `limit` - max headlines
- `format` - json or xml output
- `mode` - content mode (auto/manual/custom_only)

**content modes:**
- **auto**: pure api news from headlines.php
- **manual**: your custom headlines first, then fills remaining slots with api news  
- **custom_only**: only shows your custom headlines

**returns enhanced data:**
```json
{
  "headlines": [
    {
      "id": 1,
      "title": "headline",
      "source": "BBC", 
      "category": "technology",
      "priority": 8,
      "isCustom": false,
      "publishedAt": "2025-01-01T12:00:00Z"
    }
  ],
  "custom_count": 2,
  "api_count": 3,
  "mode": "manual",
  "meta": {
    "refreshRate": 30,
    "nextUpdate": "2025-01-01T12:30:00Z"
  }
}
```

this endpoint does the heavy lifting - auto-categorizes news, calculates priorities, mixes custom/api content

## Core Classes

### includes/NewsAPI.php
handles all gnews api integration with smart caching

**key methods:**
- `getTopHeadlines()` - fetches breaking news
- `searchByKeyword($terms)` - searches specific topics  
- automatic image extraction from article content
- file-based caching system (respects CACHE_DURATION config)

the class auto-handles api rate limits and provides fallbacks. used by headlines.php and stream-data.php

### includes/OpenAI.php 
generates ai-powered monologues for streamers (you/your bots lol) to read on stream 
also this is the section where you can edit the prompts for how the monologues will be created (what mood)


**main method:**
- `generateMonologue($headline, $context)` - creates 60-90 second scripts

**output format:**
1. **news summary** - factual breakdown of the story
2. **hot take section** - cynical/funny commentary with pop culture refs

designed for streamers who want engaging content beyond just reading headlines. integrates with stream-data.php for full automation

## Integration Patterns

**basic news display:**
1. get-settings.php (get user config)
2. headlines.php (fetch news with user's filter)
3. check-updates.php (periodic checks for new content)

**custom content management:**
1. get-custom-headlines.php (load existing)
2. save-settings.php (add/edit custom headlines)  
3. stream-data.php with mode=custom_only (display only custom)

**full streaming setup:**
1. control.php (configure everything)
2. stream-overlay.php (add to obs as browser source)
3. stream-data.php with mode=manual (mixed content)
4. openai integration for monologue generation
5. check-updates.php for live notifications

**ai monologue workflow:**
1. control.php search for news articles
2. select headline for monologue generation
3. generateMonologue() creates ai commentary
4. stream-overlay.php displays formatted monologue with styling
5. streamer reads generated content on stream

all endpoints handle errors gracefully and return consistent json responses with success/error flags. the frontend javascript handles real-time updates and provides debug interfaces for troubleshooting


## Extra

1. Test php's in test/test/test/  
    - those are to test connections mainly for gnews
        - scroll down to see all details

2. config/config.php
   - holds sensitive data like api keys 
        - Optional lets u use a databasae like sql (works without aswell)

3. assets/css
    - everything that contains style colors, rules for styling

4. cache/
    - used for caching headlines/jsons 


For "1. Test php's in test/test/test/" 

**1. config validation**
- checks if `config/config.php` exists
- verifies `GNEWS_API_KEY` is defined and shows first 10 chars
- confirms `GNEWS_BASE_URL` is set up correctly

**2. newsapi class testing**
- verifies `includes/NewsAPI.php` file exists
- tries to instantiate the NewsAPI class
- catches any errors during class creation

**3. api functionality test**
- calls `getTopHeadlines()` method
- checks if response contains articles array
- displays count of articles returned
- shows the first article title as proof it worked

**4. cache directory validation**
- checks multiple possible cache directory locations
- verifies the directory exists and is writable
- important for the caching system to work properly

**5. direct api call test**
- bypasses the NewsAPI class entirely
- makes a raw curl request to gnews api
- tests with a "breaking news" search query
- shows http response codes and any curl errors
- validates the json response structure









---

### **Preview**

---

![image](https://github.com/user-attachments/assets/0f7d8d8b-5998-4657-8bcd-b8201064805e)

---

![image](https://github.com/user-attachments/assets/e9b44fa8-8dd1-48cf-9b09-0c5922c86ced)

---
