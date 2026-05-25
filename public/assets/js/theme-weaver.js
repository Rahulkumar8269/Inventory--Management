// Theme Management with Switch
document.addEventListener('DOMContentLoaded', function() {
    const themeSwitch = document.getElementById('themeSwitch');
    
    // Load saved theme
    const savedTheme = localStorage.getItem('user_theme');
    if (savedTheme === 'dark') {
        document.documentElement.setAttribute('data-bs-theme', 'dark');
        if (themeSwitch) themeSwitch.checked = true;
    } else {
        document.documentElement.removeAttribute('data-bs-theme');
        if (themeSwitch) themeSwitch.checked = false;
    }
    
    // Theme switch event
    if (themeSwitch) {
        themeSwitch.addEventListener('change', function() {
            if (this.checked) {
                // Switch to Dark Mode
                document.documentElement.setAttribute('data-bs-theme', 'dark');
                localStorage.setItem('user_theme', 'dark');
            } else {
                // Switch to Light Mode
                document.documentElement.removeAttribute('data-bs-theme');
                localStorage.setItem('user_theme', 'light');
            }
        });
    }
});