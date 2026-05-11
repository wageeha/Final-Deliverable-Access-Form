// ========== ACCESSIBILITY PANEL ==========

class AccessibilityManager {
    constructor() {
        this.settings = this.loadSettings();
        this.init();
    }

    init() {
        this.createAccessibilityPanel();
        this.setupKeyboardShortcuts();
        this.applyStoredSettings();
        this.setupScreenReader();
        this.setupKeyboardNavigation();
    }

    // ========== CREATE ACCESSIBILITY PANEL ==========
    createAccessibilityPanel() {
        const panel = document.createElement('div');
        panel.id = 'accessibilityPanel';
        panel.className = 'accessibility-panel';
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-labelledby', 'accessibilityTitle');
        panel.innerHTML = `
            <div class="accessibility-header">
                <h2 id="accessibilityTitle">♿ Accessibility Settings</h2>
                <button class="close-btn" onclick="accessibilityManager.closePanel()" aria-label="Close accessibility panel">✕</button>
            </div>

            <div class="accessibility-content">
                
                <!-- Font Size Section -->
                <div class="accessibility-section">
                    <h3>📝 Font Size</h3>
                    <div class="font-size-options">
                        <button class="font-btn" data-size="14" onclick="accessibilityManager.setFontSize(14)" aria-label="Small font size">A</button>
                        <button class="font-btn active" data-size="16" onclick="accessibilityManager.setFontSize(16)" aria-label="Normal font size">A+</button>
                        <button class="font-btn" data-size="18" onclick="accessibilityManager.setFontSize(18)" aria-label="Large font size">A++</button>
                        <button class="font-btn" data-size="20" onclick="accessibilityManager.setFontSize(20)" aria-label="Extra large font size">A+++</button>
                    </div>
                </div>

                <!-- Color Blind Modes -->
                <div class="accessibility-section">
                    <h3>🎨 Color Blind Modes</h3>
                    <select id="colorBlindMode" onchange="accessibilityManager.setColorBlindMode(this.value)" aria-label="Select color blind mode">
                        <option value="none">Normal Vision</option>
                        <option value="deuteranopia">Deuteranopia (Red-Green)</option>
                        <option value="protanopia">Protanopia (Red-Green)</option>
                        <option value="tritanopia">Tritanopia (Blue-Yellow)</option>
                    </select>
                </div>

                <!-- High Contrast Mode -->
                <div class="accessibility-section">
                    <label class="accessibility-checkbox">
                        <input type="checkbox" id="highContrast" onchange="accessibilityManager.toggleHighContrast()" aria-label="Toggle high contrast mode">
                        <span>🌗 High Contrast Mode</span>
                    </label>
                </div>

                <!-- Screen Reader Support -->
                <div class="accessibility-section">
                    <label class="accessibility-checkbox">
                        <input type="checkbox" id="screenReader" onchange="accessibilityManager.toggleScreenReader()" aria-label="Enable screen reader support">
                        <span>👁️ Screen Reader Support</span>
                    </label>
                </div>

                <!-- Keyboard Navigation Help -->
                <div class="accessibility-section">
                    <label class="accessibility-checkbox">
                        <input type="checkbox" id="keyboardHelp" onchange="accessibilityManager.toggleKeyboardHelp()" aria-label="Show keyboard navigation help">
                        <span>⌨️ Keyboard Navigation Help</span>
                    </label>
                </div>

                <!-- Enhanced Focus Indicators -->
                <div class="accessibility-section">
                    <label class="accessibility-checkbox">
                        <input type="checkbox" id="enhancedFocus" checked onchange="accessibilityManager.toggleEnhancedFocus()" aria-label="Enable enhanced focus indicators">
                        <span>🎯 Enhanced Focus Indicators</span>
                    </label>
                </div>

                <!-- Reduce Animations -->
                <div class="accessibility-section">
                    <label class="accessibility-checkbox">
                        <input type="checkbox" id="reduceAnimations" onchange="accessibilityManager.toggleReduceAnimations()" aria-label="Reduce animations">
                        <span>⏸️ Reduce Animations</span>
                    </label>
                </div>

                <!-- Skip Links -->
                <div class="accessibility-section">
                    <label class="accessibility-checkbox">
                        <input type="checkbox" id="skipLinks" checked onchange="accessibilityManager.toggleSkipLinks()" aria-label="Show skip links">
                        <span>🔗 Show Skip Links</span>
                    </label>
                </div>

                <!-- Text Spacing -->
                <div class="accessibility-section">
                    <label class="accessibility-checkbox">
                        <input type="checkbox" id="textSpacing" onchange="accessibilityManager.toggleTextSpacing()" aria-label="Increase text spacing">
                        <span>📏 Increase Text Spacing</span>
                    </label>
                </div>

                <!-- Line Height -->
                <div class="accessibility-section">
                    <h3>📐 Line Height</h3>
                    <input type="range" id="lineHeight" min="1" max="2" step="0.1" value="1.5" 
                           onchange="accessibilityManager.setLineHeight(this.value)" aria-label="Adjust line height">
                    <span id="lineHeightValue">1.5</span>
                </div>

                <!-- Reset Button -->
                <div class="accessibility-section">
                    <button class="reset-btn" onclick="accessibilityManager.resetAll()">🔄 Reset to Default</button>
                </div>

            </div>
        `;

        document.body.appendChild(panel);

        // Create toggle button
        const toggleBtn = document.createElement('button');
        toggleBtn.id = 'accessibilityToggle';
        toggleBtn.className = 'accessibility-toggle';
        toggleBtn.setAttribute('aria-label', 'Open accessibility settings panel');
        toggleBtn.setAttribute('title', 'Alt+A: Open Accessibility Panel');
        toggleBtn.innerHTML = '♿';
        toggleBtn.onclick = () => this.togglePanel();
        document.body.appendChild(toggleBtn);
    }

    // ========== PANEL CONTROLS ==========
    togglePanel() {
        const panel = document.getElementById('accessibilityPanel');
        panel.classList.toggle('open');
        
        if(panel.classList.contains('open')) {
            document.getElementById('accessibilityToggle').setAttribute('aria-expanded', 'true');
            // Announce to screen readers
            this.announce('Accessibility panel opened');
        } else {
            document.getElementById('accessibilityToggle').setAttribute('aria-expanded', 'false');
            this.announce('Accessibility panel closed');
        }
    }

    closePanel() {
        const panel = document.getElementById('accessibilityPanel');
        panel.classList.remove('open');
        document.getElementById('accessibilityToggle').setAttribute('aria-expanded', 'false');
    }

    // ========== FONT SIZE ==========
    setFontSize(size) {
        document.documentElement.style.fontSize = size + 'px';
        
        // Update button states
        document.querySelectorAll('.font-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`.font-btn[data-size="${size}"]`).classList.add('active');
        
        this.settings.fontSize = size;
        this.saveSettings();
        this.announce(`Font size changed to ${size}px`);
    }

    // ========== COLOR BLIND MODES ==========
    setColorBlindMode(mode) {
        document.body.classList.remove('deuteranopia', 'protanopia', 'tritanopia');
        
        if(mode !== 'none') {
            document.body.classList.add(mode);
        }
        
        this.settings.colorBlindMode = mode;
        this.saveSettings();
        this.announce(`Color blind mode changed to ${mode}`);
    }

    // ========== HIGH CONTRAST ==========
    toggleHighContrast() {
        const isEnabled = document.getElementById('highContrast').checked;
        
        if(isEnabled) {
            document.body.classList.add('high-contrast');
        } else {
            document.body.classList.remove('high-contrast');
        }
        
        this.settings.highContrast = isEnabled;
        this.saveSettings();
        this.announce(`High contrast mode ${isEnabled ? 'enabled' : 'disabled'}`);
    }

    // ========== SCREEN READER SUPPORT ==========
    toggleScreenReader() {
        const isEnabled = document.getElementById('screenReader').checked;
        
        if(isEnabled) {
            document.body.classList.add('screen-reader-focus');
        } else {
            document.body.classList.remove('screen-reader-focus');
        }
        
        this.settings.screenReader = isEnabled;
        this.saveSettings();
        this.announce(`Screen reader support ${isEnabled ? 'enabled' : 'disabled'}`);
    }

    setupScreenReader() {
        // Create live region for announcements
        const liveRegion = document.createElement('div');
        liveRegion.id = 'sr-announcements';
        liveRegion.className = 'sr-only';
        liveRegion.setAttribute('role', 'status');
        liveRegion.setAttribute('aria-live', 'polite');
        liveRegion.setAttribute('aria-atomic', 'true');
        document.body.appendChild(liveRegion);

        // Add ARIA labels to interactive elements
        this.addAriaLabels();
    }

    announce(message) {
        const liveRegion = document.getElementById('sr-announcements');
        if(liveRegion) {
            liveRegion.textContent = message;
        }
    }

    addAriaLabels() {
        // Add labels to buttons that might not have visible text
        document.querySelectorAll('button').forEach(btn => {
            if(!btn.getAttribute('aria-label') && !btn.textContent.trim()) {
                btn.setAttribute('aria-label', btn.title || 'Button');
            }
        });

        // Add labels to form inputs
        document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]').forEach(input => {
            if(!input.getAttribute('aria-label')) {
                const label = input.previousElementSibling?.textContent || input.placeholder;
                if(label) {
                    input.setAttribute('aria-label', label);
                }
            }
        });
    }

    // ========== KEYBOARD NAVIGATION ==========
    setupKeyboardNavigation() {
        document.addEventListener('keydown', (e) => {
            // Skip links (Alt+S)
            if(e.altKey && e.key === 's') {
                this.focusMainContent();
            }

            // Tab navigation improvements
            if(e.key === 'Tab') {
                document.body.classList.add('keyboard-focused');
            }

            // Escape to close panel
            if(e.key === 'Escape') {
                this.closePanel();
            }
        });

        document.addEventListener('mousedown', () => {
            document.body.classList.remove('keyboard-focused');
        });
    }

    toggleKeyboardHelp() {
        const isEnabled = document.getElementById('keyboardHelp').checked;
        
        if(isEnabled) {
            this.showKeyboardHelp();
        }
        
        this.settings.keyboardHelp = isEnabled;
        this.saveSettings();
    }

    showKeyboardHelp() {
        const helpText = `
            Keyboard Shortcuts:
            - Alt+A: Open/Close Accessibility Panel
            - Alt+S: Skip to main content
            - Tab: Navigate through elements
            - Shift+Tab: Navigate backwards
            - Enter/Space: Activate buttons
            - Escape: Close dialogs
        `;
        
        this.announce(helpText);
        alert(helpText);
    }

    focusMainContent() {
        const main = document.querySelector('.main') || document.querySelector('main');
        if(main) {
            main.focus();
            this.announce('Skipped to main content');
        }
    }

    // ========== ENHANCED FOCUS ==========
    toggleEnhancedFocus() {
        const isEnabled = document.getElementById('enhancedFocus').checked;
        
        if(isEnabled) {
            document.body.classList.add('enhanced-focus');
        } else {
            document.body.classList.remove('enhanced-focus');
        }
        
        this.settings.enhancedFocus = isEnabled;
        this.saveSettings();
    }

    // ========== REDUCE ANIMATIONS ==========
    toggleReduceAnimations() {
        const isEnabled = document.getElementById('reduceAnimations').checked;
        
        if(isEnabled) {
            document.body.classList.add('reduce-animations');
        } else {
            document.body.classList.remove('reduce-animations');
        }
        
        this.settings.reduceAnimations = isEnabled;
        this.saveSettings();
        this.announce(`Animations ${isEnabled ? 'reduced' : 'enabled'}`);
    }

    // ========== SKIP LINKS ==========
    toggleSkipLinks() {
        const isEnabled = document.getElementById('skipLinks').checked;
        
        if(isEnabled) {
            this.createSkipLinks();
        }
        
        this.settings.skipLinks = isEnabled;
        this.saveSettings();
    }

    createSkipLinks() {
        let skipLinksContainer = document.getElementById('skip-links');
        
        if(!skipLinksContainer) {
            skipLinksContainer = document.createElement('nav');
            skipLinksContainer.id = 'skip-links';
            skipLinksContainer.className = 'skip-links';
            skipLinksContainer.innerHTML = `
                <a href="#main-content" onclick="accessibilityManager.focusMainContent()">Skip to main content</a>
            `;
            document.body.insertBefore(skipLinksContainer, document.body.firstChild);
        }
    }

    // ========== TEXT SPACING ==========
    toggleTextSpacing() {
        const isEnabled = document.getElementById('textSpacing').checked;
        
        if(isEnabled) {
            document.body.classList.add('text-spacing');
        } else {
            document.body.classList.remove('text-spacing');
        }
        
        this.settings.textSpacing = isEnabled;
        this.saveSettings();
    }

    // ========== LINE HEIGHT ==========
    setLineHeight(value) {
        document.documentElement.style.lineHeight = value;
        document.getElementById('lineHeightValue').textContent = value;
        
        this.settings.lineHeight = value;
        this.saveSettings();
        this.announce(`Line height adjusted to ${value}`);
    }

    // ========== SETTINGS MANAGEMENT ==========
    loadSettings() {
        const stored = localStorage.getItem('accessibilitySettings');
        return stored ? JSON.parse(stored) : {
            fontSize: 16,
            colorBlindMode: 'none',
            highContrast: false,
            screenReader: false,
            keyboardHelp: false,
            enhancedFocus: true,
            reduceAnimations: false,
            skipLinks: true,
            textSpacing: false,
            lineHeight: 1.5
        };
    }

    saveSettings() {
        localStorage.setItem('accessibilitySettings', JSON.stringify(this.settings));
    }

    applyStoredSettings() {
        // Font size
        if(this.settings.fontSize && this.settings.fontSize !== 16) {
            this.setFontSize(this.settings.fontSize);
        }

        // Color blind mode
        if(this.settings.colorBlindMode && this.settings.colorBlindMode !== 'none') {
            document.body.classList.add(this.settings.colorBlindMode);
            document.getElementById('colorBlindMode').value = this.settings.colorBlindMode;
        }

        // High contrast
        if(this.settings.highContrast) {
            document.body.classList.add('high-contrast');
            document.getElementById('highContrast').checked = true;
        }

        // Screen reader
        if(this.settings.screenReader) {
            document.body.classList.add('screen-reader-focus');
            document.getElementById('screenReader').checked = true;
        }

        // Enhanced focus
        if(this.settings.enhancedFocus) {
            document.body.classList.add('enhanced-focus');
            document.getElementById('enhancedFocus').checked = true;
        }

        // Reduce animations
        if(this.settings.reduceAnimations) {
            document.body.classList.add('reduce-animations');
            document.getElementById('reduceAnimations').checked = true;
        }

        // Skip links
        if(this.settings.skipLinks) {
            this.createSkipLinks();
            document.getElementById('skipLinks').checked = true;
        }

        // Text spacing
        if(this.settings.textSpacing) {
            document.body.classList.add('text-spacing');
            document.getElementById('textSpacing').checked = true;
        }

        // Line height
        if(this.settings.lineHeight) {
            document.documentElement.style.lineHeight = this.settings.lineHeight;
            document.getElementById('lineHeight').value = this.settings.lineHeight;
            document.getElementById('lineHeightValue').textContent = this.settings.lineHeight;
        }
    }

    resetAll() {
        if(confirm('Reset all accessibility settings to default?')) {
            // Reset checkboxes
            document.getElementById('highContrast').checked = false;
            document.getElementById('screenReader').checked = false;
            document.getElementById('keyboardHelp').checked = false;
            document.getElementById('enhancedFocus').checked = true;
            document.getElementById('reduceAnimations').checked = false;
            document.getElementById('skipLinks').checked = true;
            document.getElementById('textSpacing').checked = false;

            // Reset selects
            document.getElementById('colorBlindMode').value = 'none';

            // Reset font size
            this.setFontSize(16);

            // Reset line height
            this.setLineHeight(1.5);

            // Remove classes
            document.body.classList.remove('high-contrast', 'screen-reader-focus', 'reduce-animations', 'text-spacing', 'deuteranopia', 'protanopia', 'tritanopia');
            document.body.classList.add('enhanced-focus');

            // Reset settings
            this.settings = this.loadSettings();
            this.saveSettings();

            this.announce('Accessibility settings reset to default');
            alert('✅ Settings reset to default');
        }
    }
}

// ========== KEYBOARD SHORTCUT ==========
document
