// Dashboard-specific JavaScript functionality

// Initialize dashboard when page loads
document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
});

// Dashboard initialization
function initializeDashboard() {
    console.log('Dashboard initialized');
    
    // Load user-specific data
    loadUserData();
    
    // Set up real-time updates if needed
    setupRealTimeUpdates();
    
    // Initialize any charts or graphs
    initializeCharts();
}

// Load user data and update dashboard
function loadUserData() {
    const currentUser = localStorage.getItem('currentUser');
    if (currentUser) {
        const user = JSON.parse(currentUser);
        updateDashboardWelcome(user);
        
        // Load user-specific content based on user type
        switch(user.user_type) {
            case 'client':
                loadClientData(user);
                break;
            case 'employee':
                loadEmployeeData(user);
                break;
            case 'admin':
                loadAdminData(user);
                break;
        }
    }
}

// Update welcome message
function updateDashboardWelcome(user) {
    const welcomeElement = document.querySelector('.dashboard-welcome h1');
    if (welcomeElement) {
        welcomeElement.textContent = `Welcome, ${user.first_name} ${user.last_name}`;
    }
}

// Client-specific data loading
function loadClientData(user) {
    console.log('Loading client data for:', user.email);
    // Implement client-specific data loading
    // Example: Load orders, invoices, etc.
}

// Employee-specific data loading
function loadEmployeeData(user) {
    console.log('Loading employee data for:', user.employee_id);
    // Implement employee-specific data loading
    // Example: Load tasks, schedule, etc.
}

// Admin-specific data loading
function loadAdminData(user) {
    console.log('Loading admin data for:', user.email);
    // Implement admin-specific data loading
    // Example: Load system stats, user counts, etc.
}

// Real-time updates setup
function setupRealTimeUpdates() {
    // Set up WebSocket or polling for real-time updates
    // This would be implemented based on your backend capabilities
    
    // Example: Poll for updates every 30 seconds
    setInterval(() => {
        checkForUpdates();
    }, 30000);
}

// Check for system updates
function checkForUpdates() {
    // This would make an API call to check for new data
    console.log('Checking for updates...');
}

// Initialize charts and graphs
function initializeCharts() {
    // Initialize any dashboard charts using Chart.js or similar library
    // This is a placeholder for chart initialization
    
    const ctx = document.getElementById('dashboardChart');
    if (ctx) {
        // Chart initialization code would go here
        console.log('Charts initialized');
    }
}

// Notification system for dashboard
function showDashboardNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `dashboard-notification ${type}`;
    notification.innerHTML = `
        <i class="fas ${getNotificationIcon(type)}"></i>
        <span>${message}</span>
        <button class="close-notification" onclick="this.parentElement.remove()">&times;</button>
    `;
    
    // Add styles if not already present
    if (!document.querySelector('.dashboard-notification')) {
        const style = document.createElement('style');
        style.textContent = `
            .dashboard-notification {
                position: fixed;
                top: 100px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 5px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                z-index: 3000;
                animation: slideIn 0.3s ease;
                max-width: 350px;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .dashboard-notification.info {
                background: #2196F3;
                color: white;
            }
            .dashboard-notification.success {
                background: #4CAF50;
                color: white;
            }
            .dashboard-notification.warning {
                background: #FF9800;
                color: white;
            }
            .dashboard-notification.error {
                background: #f44336;
                color: white;
            }
            .close-notification {
                background: none;
                border: none;
                color: inherit;
                font-size: 1.2rem;
                cursor: pointer;
                margin-left: auto;
            }
        `;
        document.head.appendChild(style);
    }
    
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }
    }, 5000);
}

// Get appropriate icon for notification type
function getNotificationIcon(type) {
    switch(type) {
        case 'success': return 'fa-check-circle';
        case 'warning': return 'fa-exclamation-triangle';
        case 'error': return 'fa-times-circle';
        default: return 'fa-info-circle';
    }
}

// Export data functionality
function exportData(dataType, format = 'csv') {
    console.log(`Exporting ${dataType} as ${format}`);
    // Implement data export functionality
    showDashboardNotification(`Exporting ${dataType} data...`, 'info');
}

// Search functionality
function searchDashboard(query) {
    console.log('Searching for:', query);
    // Implement dashboard search functionality
}

// Theme switcher
function toggleTheme() {
    const body = document.body;
    body.classList.toggle('dark-theme');
    
    // Save theme preference
    const isDark = body.classList.contains('dark-theme');
    localStorage.setItem('dashboardTheme', isDark ? 'dark' : 'light');
    
    showDashboardNotification(`Theme switched to ${isDark ? 'dark' : 'light'} mode`, 'info');
}

// Load saved theme preference
function loadThemePreference() {
    const savedTheme = localStorage.getItem('dashboardTheme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
    }
}

// Initialize theme on load
loadThemePreference();

// Make functions available globally
window.showDashboardNotification = showDashboardNotification;
window.exportData = exportData;
window.toggleTheme = toggleTheme;