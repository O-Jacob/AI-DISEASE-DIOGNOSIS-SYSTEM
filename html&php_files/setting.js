// Load settings from localStorage
function applySettings() {
    const isDarkMode = localStorage.getItem("darkMode") === 'on';
    const fontSize = localStorage.getItem("fontSize") || 'medium';

    document.body.style.backgroundColor = isDarkMode ? '#1e1e1e' : '#f5f5f5';
    document.body.style.color = isDarkMode ? 'white' : 'black';
    document.body.style.fontSize = fontSize === 'small' ? '14px' : (fontSize === 'large' ? '20px' : '16px');
}

// Apply settings when the page loads
window.addEventListener('load', applySettings);
