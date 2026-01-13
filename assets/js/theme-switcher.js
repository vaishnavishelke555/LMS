// Theme Switcher Script
document.addEventListener('DOMContentLoaded', function() {
    // Create theme selector
    const themeSelector = document.createElement('div');
    themeSelector.className = 'theme-selector';
    themeSelector.innerHTML = `
        <select id="theme-select">
            <option value="default">🌊 Ocean Blue</option>
            <option value="green">🌿 Emerald Green</option>
            <option value="purple">👑 Royal Purple</option>
            <option value="orange">🌅 Sunset Orange</option>
            <option value="red">🔴 Crimson Red</option>
            <option value="dark">🌙 Midnight Dark</option>
            <option value="yellow">⭐ Golden Yellow</option>
            <option value="teal">💎 Teal Cyan</option>
            <option value="pink">🌸 Pink Rose</option>
        </select>
    `;

    // Insert theme selector in navbar or header
    const nav = document.querySelector('.nav') || document.querySelector('header');
    if (nav) {
        nav.appendChild(themeSelector);
    } else {
        // Fallback: insert at top of body
        document.body.insertBefore(themeSelector, document.body.firstChild);
    }

    const select = document.getElementById('theme-select');

    // Load saved theme
    const savedTheme = localStorage.getItem('selectedTheme') || 'default';
    select.value = savedTheme;
    document.documentElement.setAttribute('data-theme', savedTheme);

    // Handle theme change
    select.addEventListener('change', function() {
        const selectedTheme = this.value;
        document.documentElement.setAttribute('data-theme', selectedTheme);
        localStorage.setItem('selectedTheme', selectedTheme);

        // Add smooth transition
        document.body.style.transition = 'background 0.5s ease, color 0.5s ease';
        setTimeout(() => {
            document.body.style.transition = '';
        }, 500);
    });
});
