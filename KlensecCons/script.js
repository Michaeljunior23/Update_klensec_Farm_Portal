// ===== MODAL FUNCTIONS =====
function openModal(portalType) {
    const modalElement = document.getElementById(portalType + 'Modal');
    if (modalElement) {
        modalElement.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        modalElement.style.display = 'none';
        document.body.style.overflow = 'auto';
        const form = modalElement.querySelector('form');
        if (form) form.reset();
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        const modalId = event.target.id;
        closeModal(modalId);
    }
};

// ===== NOTIFICATION SYSTEM =====
function showNotification(message, type) {
    const existingNotifications = document.querySelectorAll('.custom-notification');
    existingNotifications.forEach(notification => notification.remove());

    const notification = document.createElement('div');
    notification.className = `custom-notification ${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${type === 'success' ? '#4CAF50' : '#f44336'};
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 3000;
        max-width: 400px;
        animation: slideInRight 0.3s ease;
    `;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i> 
        ${message}
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }
    }, 4000);
}

// ===== AUTHENTICATION =====
async function phpLogin(portalType, identifier, password) {
    console.log('Login attempt:', portalType, identifier, password);
    
    const submitBtn = document.querySelector(`#${portalType}Form button[type="submit"]`);
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('auth/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                identifier: identifier,
                password: password,
                user_type: portalType
            })
        });
        
        const result = await response.json();
        console.log('Login response:', result);
        
        if (result.success) {
            showNotification('Login Successful! Redirecting...', 'success');
            localStorage.setItem('currentUser', JSON.stringify(result.user));
            closeModal(portalType + 'Modal');
            
            setTimeout(() => {
                redirectToDashboard(portalType);
            }, 1000);
            
            return true;
        } else {
            showNotification(result.message || 'Login failed. Please check your credentials.', 'error');
            return false;
        }
    } catch (error) {
        console.error('Login error:', error);
        showNotification('Network error. Please check your connection and try again.', 'error');
        return false;
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
}

function redirectToDashboard(userType) {
    const dashboards = {
        'client': 'dashboard/client/',
        'employee': 'dashboard/employee/', 
        'admin': 'dashboard/admin/'
    };
    
    if (dashboards[userType]) {
        window.location.href = dashboards[userType];
    } else {
        console.error('Unknown user type:', userType);
        showNotification('Error: Unknown user type', 'error');
    }
}

// ===== PAYMENT SYSTEM =====
function showPaymentModal(productName, price) {
    const paymentModal = document.createElement('div');
    paymentModal.id = 'paymentModal';
    paymentModal.className = 'modal';
    paymentModal.style.display = 'flex';
    paymentModal.innerHTML = `
        <div class="modal-content" style="max-width: 500px;">
            <span class="close-modal" onclick="closeModal('paymentModal')">&times;</span>
            <h2><i class="fas fa-credit-card"></i> Complete Purchase</h2>
            <p>You're purchasing: <strong>${productName}</strong></p>
            <p>Total Amount: <strong style="color: #2e7d32; font-size: 1.2rem;">${price}</strong></p>
            
            <div class="payment-methods">
                <h3>Select Payment Method</h3>
                
                <div class="payment-option" onclick="selectPayment('mobile_money')">
                    <i class="fas fa-mobile-alt"></i>
                    <div>
                        <strong>Mobile Money</strong>
                        <small>MTN, Vodafone, AirtelTigo</small>
                    </div>
                    <i class="fas fa-check" style="display: none;"></i>
                </div>
                
                <div class="payment-option" onclick="selectPayment('bank')">
                    <i class="fas fa-university"></i>
                    <div>
                        <strong>Bank Transfer</strong>
                        <small>Ghana Commercial Bank, Ecobank</small>
                    </div>
                    <i class="fas fa-check" style="display: none;"></i>
                </div>
                
                <div class="payment-option" onclick="selectPayment('card')">
                    <i class="fas fa-credit-card"></i>
                    <div>
                        <strong>Credit/Debit Card</strong>
                        <small>Visa, Mastercard, American Express</small>
                    </div>
                    <i class="fas fa-check" style="display: none;"></i>
                </div>
            </div>
            
            <div id="paymentDetails" style="display: none; margin-top: 20px;">
                <div id="mobileMoneyDetails">
                    <h4>Mobile Money Payment</h4>
                    <input type="tel" placeholder="Enter your mobile number" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px;">
                    <button class="btn" style="width: 100%; background: #2196F3; color: white;" onclick="processPayment('mobile_money', '${productName}', '${price}')">
                        Pay with Mobile Money
                    </button>
                </div>
                
                <div id="bankDetails">
                    <h4>Bank Transfer Details</h4>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;">
                        <p><strong>Bank:</strong> Ghana Commercial Bank</p>
                        <p><strong>Account Name:</strong> Klensec Farm Ltd</p>
                        <p><strong>Account Number:</strong> 1234567890</p>
                        <p><strong>Branch:</strong> Accra Main</p>
                    </div>
                    <button class="btn" style="width: 100%; background: #2196F3; color: white;" onclick="processPayment('bank', '${productName}', '${price}')">
                        I have made the transfer
                    </button>
                </div>
                
                <div id="cardDetails">
                    <h4>Card Payment</h4>
                    <input type="text" placeholder="Card Number" style="width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 5px;">
                    <div style="display: flex; gap: 10px;">
                        <input type="text" placeholder="MM/YY" style="flex: 1; padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 5px;">
                        <input type="text" placeholder="CVV" style="flex: 1; padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <button class="btn" style="width: 100%; background: #2196F3; color: white; margin-top: 10px;" onclick="processPayment('card', '${productName}', '${price}')">
                        Pay with Card
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(paymentModal);
}

function selectPayment(method) {
    // Reset all selections
    document.querySelectorAll('.payment-option').forEach(option => {
        option.style.background = '#f8f9fa';
        option.querySelector('.fa-check').style.display = 'none';
    });
    
    // Highlight selected
    const selectedOption = event.currentTarget;
    selectedOption.style.background = '#e3f2fd';
    selectedOption.querySelector('.fa-check').style.display = 'inline-block';
    
    // Show payment details
    const paymentDetails = document.getElementById('paymentDetails');
    paymentDetails.style.display = 'block';
    
    // Hide all detail sections
    document.getElementById('mobileMoneyDetails').style.display = 'none';
    document.getElementById('bankDetails').style.display = 'none';
    document.getElementById('cardDetails').style.display = 'none';
    
    // Show selected detail section
    document.getElementById(method + 'Details').style.display = 'block';
}

function processPayment(method, productName, price) {
    showNotification(`Payment processing for ${productName} via ${method}...`, 'success');
    setTimeout(() => {
        showNotification(`Payment successful! ${productName} has been added to your orders.`, 'success');
        closeModal('paymentModal');
        
        // Add to orders in localStorage
        const order = {
            id: Date.now(),
            product: productName,
            price: price,
            method: method,
            date: new Date().toLocaleDateString(),
            status: 'processing'
        };
        
        let orders = JSON.parse(localStorage.getItem('userOrders') || '[]');
        orders.push(order);
        localStorage.setItem('userOrders', JSON.stringify(orders));
    }, 2000);
}

// ===== FORM HANDLING =====
document.addEventListener('DOMContentLoaded', function() {
    // Form submit handlers
    document.getElementById('clientForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = document.getElementById('clientEmail').value;
        const password = document.getElementById('clientPassword').value;
        phpLogin('client', email, password);
    });
    
    document.getElementById('employeeForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const empId = document.getElementById('employeeId').value;
        const password = document.getElementById('employeePassword').value;
        phpLogin('employee', empId, password);
    });
    
    document.getElementById('adminForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const username = document.getElementById('adminUsername').value;
        const password = document.getElementById('adminPassword').value;
        phpLogin('admin', username, password);
    });
    
    // Check if already logged in
    const currentUser = localStorage.getItem('currentUser');
    if (currentUser) {
        const user = JSON.parse(currentUser);
        updateUIForLoggedInUser(user);
    }
    
    // Add CSS styles
    if (!document.querySelector('#dynamic-styles')) {
        const style = document.createElement('style');
        style.id = 'dynamic-styles';
        style.textContent = `
            @keyframes slideInRight {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOutRight {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
            .payment-methods {
                margin: 20px 0;
            }
            .payment-option {
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 15px;
                background: #f8f9fa;
                border-radius: 8px;
                margin: 10px 0;
                cursor: pointer;
                transition: all 0.3s ease;
                border: 2px solid transparent;
            }
            .payment-option:hover {
                background: #e3f2fd;
                border-color: #2196F3;
            }
            .payment-option i:first-child {
                font-size: 1.5rem;
                color: #2196F3;
            }
            .payment-option i:last-child {
                margin-left: auto;
                color: #4CAF50;
            }
            .access-portal-header {
                background: linear-gradient(135deg, #2e7d32, #4caf50);
                color: white;
                padding: 30px 0;
                margin-bottom: 30px;
            }
            .access-portal-content {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 20px 40px 20px;
            }
            .portal-back-btn {
                background: rgba(255,255,255,0.2);
                color: white;
                border: 1px solid rgba(255,255,255,0.3);
                padding: 10px 20px;
                border-radius: 5px;
                cursor: pointer;
                margin-bottom: 20px;
            }
            .portal-back-btn:hover {
                background: rgba(255,255,255,0.3);
            }
            .product-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin: 30px 0;
            }
            .product-card {
                background: #f8f9fa;
                border-radius: 10px;
                padding: 20px;
                text-align: center;
                border: 1px solid #e9ecef;
                transition: transform 0.3s ease;
            }
            .product-card:hover {
                transform: translateY(-5px);
            }
            .service-card {
                background: white;
                border-radius: 10px;
                padding: 25px;
                margin: 20px 0;
                border-left: 4px solid #2e7d32;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .location-card {
                background: #e8f5e8;
                padding: 20px;
                border-radius: 8px;
                margin: 15px 0;
                border-left: 4px solid #ff9800;
            }
            .sustainability-metric {
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: white;
                padding: 20px;
                border-radius: 8px;
                margin: 15px 0;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            .stat-badge {
                padding: 5px 10px;
                border-radius: 15px;
                font-size: 0.8rem;
                font-weight: 500;
            }
            .stat-active {
                background: #e8f5e8;
                color: #2e7d32;
            }
            .stat-pending {
                background: #fff3cd;
                color: #856404;
            }
        `;
        document.head.appendChild(style);
    }
});

function updateUIForLoggedInUser(user) {
    const authButtons = document.querySelector('.auth-buttons');
    if (authButtons) {
        authButtons.innerHTML = `
            <div class="user-info">
                <span>Welcome, ${user.first_name}</span>
                <button class="btn btn-logout" onclick="logout()">Logout</button>
            </div>
        `;
    }
}

function logout() {
    localStorage.removeItem('currentUser');
    localStorage.removeItem('userOrders');
    localStorage.removeItem('userCart');
    window.location.href = 'index.html';
}

// Mobile menu
document.querySelector('.mobile-menu')?.addEventListener('click', function() {
    const nav = document.querySelector('nav ul');
    if (nav) {
        nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
    }
});

// ===== ACCESS PORTAL FUNCTIONS =====
function showAccessPortalContent(section) {
    console.log('Showing Access Portal section:', section);
    closeModal('generalModal');
    
    const existingPortal = document.getElementById('accessPortalContent');
    if (existingPortal) existingPortal.remove();
    
    const portalContainer = document.createElement('div');
    portalContainer.id = 'accessPortalContent';
    portalContainer.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        z-index: 2000;
        overflow-y: auto;
    `;
    
    let content = '';
    switch(section) {
        case 'products': content = getProductsContent(); break;
        case 'services': content = getServicesContent(); break;
        case 'locations': content = getLocationsContent(); break;
        case 'sustainability': content = getSustainabilityContent(); break;
        default: content = getDefaultContent();
    }
    
    portalContainer.innerHTML = content;
    document.body.appendChild(portalContainer);
}

// Content for Products section
function getProductsContent() {
    return `
        <div class="access-portal-header">
            <div class="access-portal-content">
                <button class="portal-back-btn" onclick="closeAccessPortal()">
                    <i class="fas fa-arrow-left"></i> Back to Portal
                </button>
                <h1><i class="fas fa-seedling"></i> Explore Our Products</h1>
                <p>Discover our wide range of organic and sustainable farm products</p>
            </div>
        </div>
        
        <div class="access-portal-content">
            <div class="search-filter" style="display: flex; gap: 15px; margin: 20px 0;">
                <input type="text" placeholder="Search products..." style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                <select style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option>All Categories</option>
                    <option>Vegetables</option>
                    <option>Fruits</option>
                    <option>Grains</option>
                    <option>Dairy</option>
                </select>
            </div>

            <div class="product-grid">
                <div class="product-card">
                    <i class="fas fa-carrot" style="font-size: 3rem; color: #ff9800; margin-bottom: 15px;"></i>
                    <h3>Organic Carrots</h3>
                    <p>Fresh, crunchy carrots grown using sustainable methods</p>
                    <div style="color: #2e7d32; font-size: 1.2rem; font-weight: bold; margin: 10px 0;">₵ 8.75/kg</div>
                    <span class="stat-badge stat-active">In Stock</span>
                    <button class="btn" style="width: 100%; margin-top: 10px; background: #2196F3; color: white;" onclick="showPaymentModal('Organic Carrots', '₵ 8.75')">
                        <i class="fas fa-shopping-cart"></i> Buy Now
                    </button>
                </div>
                
                <div class="product-card">
                    <i class="fas fa-apple-alt" style="font-size: 3rem; color: #f44336; margin-bottom: 15px;"></i>
                    <h3>Fresh Apples</h3>
                    <p>Sweet and crisp apples from our orchards</p>
                    <div style="color: #2e7d32; font-size: 1.2rem; font-weight: bold; margin: 10px 0;">₵ 12.50/kg</div>
                    <span class="stat-badge stat-active">In Stock</span>
                    <button class="btn" style="width: 100%; margin-top: 10px; background: #2196F3; color: white;" onclick="showPaymentModal('Fresh Apples', '₵ 12.50')">
                        <i class="fas fa-shopping-cart"></i> Buy Now
                    </button>
                </div>
                
                <div class="product-card">
                    <i class="fas fa-egg" style="font-size: 3rem; color: #ffeb3b; margin-bottom: 15px;"></i>
                    <h3>Free-range Eggs</h3>
                    <p>Farm fresh eggs from happy chickens</p>
                    <div style="color: #2e7d32; font-size: 1.2rem; font-weight: bold; margin: 10px 0;">₵ 18.00/dozen</div>
                    <span class="stat-badge stat-active">In Stock</span>
                    <button class="btn" style="width: 100%; margin-top: 10px; background: #2196F3; color: white;" onclick="showPaymentModal('Free-range Eggs', '₵ 18.00')">
                        <i class="fas fa-shopping-cart"></i> Buy Now
                    </button>
                </div>
                
                <div class="product-card">
                    <i class="fas fa-wheat" style="font-size: 3rem; color: #8d6e63; margin-bottom: 15px;"></i>
                    <h3>Organic Wheat</h3>
                    <p>Premium quality grains for your kitchen</p>
                    <div style="color: #2e7d32; font-size: 1.2rem; font-weight: bold; margin: 10px 0;">₵ 6.25/kg</div>
                    <span class="stat-badge stat-active">In Stock</span>
                    <button class="btn" style="width: 100%; margin-top: 10px; background: #2196F3; color: white;" onclick="showPaymentModal('Organic Wheat', '₵ 6.25')">
                        <i class="fas fa-shopping-cart"></i> Buy Now
                    </button>
                </div>
            </div>
        </div>
    `;
}

// Content for Services section
function getServicesContent() {
    return `
        <div class="access-portal-header">
            <div class="access-portal-content">
                <button class="portal-back-btn" onclick="closeAccessPortal()">
                    <i class="fas fa-arrow-left"></i> Back to Portal
                </button>
                <h1><i class="fas fa-concierge-bell"></i> Our Services</h1>
                <p>Comprehensive agricultural services to support farmers and customers</p>
            </div>
        </div>
        
        <div class="access-portal-content">
            <div class="service-card">
                <h3><i class="fas fa-tractor" style="color: #2e7d32;"></i> Farm Equipment Rental</h3>
                <p>Modern farming equipment available for rent at competitive prices. We provide everything from tractors to irrigation systems.</p>
                <div style="display: flex; justify-content: space-between; margin-top: 15px; flex-wrap: wrap;">
                    <span><strong>Availability:</strong> All Regions</span>
                    <span><strong>Starting at:</strong> ₵ 150/day</span>
                    <span><strong>Delivery:</strong> Available</span>
                </div>
                <button class="btn" style="margin-top: 15px; background: #2e7d32; color: white;" onclick="showNotification('Equipment rental service requested! We will contact you shortly.', 'success')">
                    <i class="fas fa-calendar-check"></i> Book Equipment
                </button>
            </div>
            
            <div class="service-card">
                <h3><i class="fas fa-graduation-cap" style="color: #ff9800;"></i> Agricultural Training</h3>
                <p>Expert-led training programs covering modern farming techniques, sustainable practices, and business management.</p>
                <div style="display: flex; justify-content: space-between; margin-top: 15px; flex-wrap: wrap;">
                    <span><strong>Next Session:</strong> Feb 15, 2024</span>
                    <span><strong>Duration:</strong> 6 weeks</span>
                    <span><strong>Cost:</strong> ₵ 500</span>
                </div>
                <button class="btn" style="margin-top: 15px; background: #ff9800; color: white;" onclick="showPaymentModal('Agricultural Training Program', '₵ 500')">
                    <i class="fas fa-user-graduate"></i> Enroll Now
                </button>
            </div>
            
            <div class="service-card">
                <h3><i class="fas fa-truck" style="color: #2196f3;"></i> Delivery Services</h3>
                <p>Reliable delivery of farm products to your doorstep. We ensure fresh produce reaches you within 24-48 hours.</p>
                <div style="display: flex; justify-content: space-between; margin-top: 15px; flex-wrap: wrap;">
                    <span><strong>Coverage:</strong> Nationwide</span>
                    <span><strong>Delivery Time:</strong> 24-48 hours</span>
                    <span><strong>Cost:</strong> From ₵ 25</span>
                </div>
                <button class="btn" style="margin-top: 15px; background: #2196f3; color: white;" onclick="showNotification('Delivery service activated for your account!', 'success')">
                    <i class="fas fa-truck-loading"></i> Activate Delivery
                </button>
            </div>
        </div>
    `;
}

// Content for Locations section
function getLocationsContent() {
    return `
        <div class="access-portal-header">
            <div class="access-portal-content">
                <button class="portal-back-btn" onclick="closeAccessPortal()">
                    <i class="fas fa-arrow-left"></i> Back to Portal
                </button>
                <h1><i class="fas fa-map-marker-alt"></i> Farm Locations</h1>
                <p>Our network of sustainable farms across Ghana</p>
            </div>
        </div>
        
        <div class="access-portal-content">
            <div class="location-card">
                <h3><i class="fas fa-map-pin" style="color: #f44336;"></i> Ashanti Region Farm</h3>
                <p><strong>Location:</strong> Kumasi, Ashanti Region</p>
                <p><strong>Size:</strong> 250 acres of fertile farmland</p>
                <p><strong>Specialization:</strong> Vegetables & Fruits</p>
                <p><strong>Established:</strong> 2015</p>
                <p><strong>Contact:</strong> +233 20 123 4567</p>
                <div style="margin-top: 10px;">
                    <span class="stat-badge stat-active">Operational</span>
                    <span class="stat-badge" style="background: #e3f2fd; color: #1976d2;">Organic Certified</span>
                </div>
                <button class="btn" style="margin-top: 15px; background: #f44336; color: white;" onclick="showNotification('Farm visit scheduled! We will contact you to confirm details.', 'success')">
                    <i class="fas fa-calendar-alt"></i> Schedule Visit
                </button>
            </div>
            
            <div class="location-card">
                <h3><i class="fas fa-map-pin" style="color: #2196f3;"></i> Greater Accra Farm</h3>
                <p><strong>Location:</strong> Accra Plains, Greater Accra</p>
                <p><strong>Size:</strong> 180 acres</p>
                <p><strong>Specialization:</strong> Poultry & Dairy</p>
                <p><strong>Established:</strong> 2018</p>
                <p><strong>Contact:</strong> +233 20 234 5678</p>
                <div style="margin-top: 10px;">
                    <span class="stat-badge stat-active">Operational</span>
                    <span class="stat-badge" style="background: #e3f2fd; color: #1976d2;">Free-range Certified</span>
                </div>
                <button class="btn" style="margin-top: 15px; background: #2196f3; color: white;" onclick="showNotification('Farm visit scheduled! We will contact you to confirm details.', 'success')">
                    <i class="fas fa-calendar-alt"></i> Schedule Visit
                </button>
            </div>
        </div>
    `;
}

// Content for Sustainability section
function getSustainabilityContent() {
    return `
        <div class="access-portal-header">
            <div class="access-portal-content">
                <button class="portal-back-btn" onclick="closeAccessPortal()">
                    <i class="fas fa-arrow-left"></i> Back to Portal
                </button>
                <h1><i class="fas fa-leaf"></i> Sustainability Initiatives</h1>
                <p>Our commitment to environmental stewardship and sustainable farming practices</p>
            </div>
        </div>
        
        <div class="access-portal-content">
            <div style="background: #e8f5e8; padding: 30px; border-radius: 12px; margin: 20px 0;">
                <h3 style="color: #2e7d32;"><i class="fas fa-recycle"></i> Our Sustainability Mission</h3>
                <p>At Klensec Farm, we are committed to sustainable agriculture that protects our environment, supports our communities, and ensures the long-term viability of our farming practices. We believe in farming that works with nature, not against it.</p>
            </div>

            <h2>Environmental Impact Metrics</h2>
            <div class="sustainability-metric">
                <div style="display: flex; align-items: center;">
                    <i class="fas fa-tint" style="color: #2196f3; font-size: 2rem; margin-right: 15px;"></i>
                    <div>
                        <div style="font-weight: bold;">Water Conservation</div>
                        <small>Smart irrigation systems</small>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 1.5rem; font-weight: bold; color: #2e7d32;">45% Reduction</div>
                    <small>Compared to 2020 baseline</small>
                </div>
            </div>
            
            <div class="sustainability-metric">
                <div style="display: flex; align-items: center;">
                    <i class="fas fa-solar-panel" style="color: #ff9800; font-size: 2rem; margin-right: 15px;"></i>
                    <div>
                        <div style="font-weight: bold;">Renewable Energy</div>
                        <small>Solar power adoption</small>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 1.5rem; font-weight: bold; color: #2e7d32;">65% Powered</div>
                    <small>All farm operations</small>
                </div>
            </div>
            
            <div class="sustainability-metric">
                <div style="display: flex; align-items: center;">
                    <i class="fas fa-recycle" style="color: #4caf50; font-size: 2rem; margin-right: 15px;"></i>
                    <div>
                        <div style="font-weight: bold;">Waste Management</div>
                        <small>Composting & recycling</small>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 1.5rem; font-weight: bold; color: #2e7d32;">92% Recycled</div>
                    <small>Farm waste materials</small>
                </div>
            </div>

            <button class="btn" style="width: 100%; margin-top: 30px; background: #2e7d32; color: white; padding: 15px;" onclick="showNotification('Thank you for your interest in our sustainability efforts! We will send you our full report.', 'success')">
                <i class="fas fa-download"></i> Download Full Sustainability Report
            </button>
        </div>
    `;
}

function getDefaultContent() {
    return `
        <div class="access-portal-header">
            <div class="access-portal-content">
                <button class="portal-back-btn" onclick="closeAccessPortal()">
                    <i class="fas fa-arrow-left"></i> Back to Portal
                </button>
                <h1><i class="fas fa-door-open"></i> Access Portal</h1>
                <p>Welcome to Klensec Farm General Access Portal</p>
            </div>
        </div>
        
        <div class="access-portal-content">
            <p>Please select a section from the main portal to explore our products, services, locations, and sustainability initiatives.</p>
        </div>
    `;
}

function closeAccessPortal() {
    const portalContent = document.getElementById('accessPortalContent');
    if (portalContent) portalContent.remove();
    openModal('general');
}

console.log('Klensec Farm Portal JavaScript loaded successfully!');