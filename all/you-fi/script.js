// LAN Marketplace - Main JavaScript File

// Global Variables
let currentUser = null;
let networks = [];
let cart = [];
let currentPage = 1;
const itemsPerPage = 6;

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Initialize Application
function initializeApp() {
    loadMockData();
    setupEventListeners();
    checkUserSession();
    loadNetworks();
    updateCartDisplay();
    initializeTheme();
}

// Mock Data
function loadMockData() {
    // Sample networks data
    networks = [
        {
            id: 1,
            name: "شبكة الثورة",
            area: "صنعاء",
            description: "شبكة إنترنت عالية السرعة مع تغطية ممتازة في جميع أنحاء صنعاء",
            rating: 4.8,
            reviews: 125,
            image: "network1.jpg",
            features: ["فايبر أوبتك", "دعم 24/7", "سرعة عالية"],
            plans: [
                { id: 1, name: "الباقة الأساسية", speed: "10 Mbps", price: 3000, duration: "شهر" },
                { id: 2, name: "الباقة المتوسطة", speed: "25 Mbps", price: 5000, duration: "شهر" },
                { id: 3, name: "الباقة المتقدمة", speed: "50 Mbps", price: 8000, duration: "شهر" }
            ],
            owner: "أحمد محمد",
            contact: "+967 1 234 567"
        },
        {
            id: 2,
            name: "شبكة تيرا-نت",
            area: "اب",
            description: "خدمة إنترنت موثوقة مع أحدث التقنيات في اب",
            rating: 4.6,
            reviews: 89,
            image: "network2.jpg",
            features: ["تقنية 5G", "استقرار عالي", "أسعار منافسة"],
            plans: [
                { id: 4, name: "الباقة الاقتصادية", speed: "5 Mbps", price: 2500, duration: "شهر" },
                { id: 5, name: "الباقة العائلية", speed: "20 Mbps", price: 4500, duration: "شهر" },
                { id: 6, name: "الباقة التجارية", speed: "100 Mbps", price: 12000, duration: "شهر" }
            ],
            owner: "فاتن الحيافي",
            contact: "+967 2 345 678"
        },
        {
            id: 3,
            name: "شبكة قلعة القاهرة",
            area: "تعز",
            description: "شبكة ذكية مع خدمات متطورة وسرعات مذهلة",
            rating: 4.9,
            reviews: 156,
            image: "network3.jpg",
            features: ["AI مدمج", "حماية متقدمة", "سرعة فائقة"],
            plans: [
                { id: 7, name: "الباقة الطلابية", speed: "15 Mbps", price: 3500, duration: "شهر" },
                { id: 8, name: "الباقة المنزلية", speed: "30 Mbps", price: 6000, duration: "شهر" },
                { id: 9, name: "الباقة الاحترافية", speed: "75 Mbps", price: 10000, duration: "شهر" }
            ],
            owner: "قاسم عبده",
            contact: "+967 4 456 789"
        },
        {
            id: 4,
            name: "شبكة الميناء",
            area: "الحديدة",
            description: "خدمة إنترنت مميزة للمناطق الساحلية مع تغطية واسعة",
            rating: 4.4,
            reviews: 67,
            image: "network4.jpg",
            features: [ "تغطية مستمرة", "دعم متواصل"],
            plans: [
                { id: 10, name: "الباقة الفضية", speed: "8 Mbps", price: 2800, duration: "شهر" },
                { id: 11, name: "الباقة الذهبية", speed: "18 Mbps", price: 4200, duration: "شهر" },
                { id: 12, name: "الباقة الالماسية", speed: "40 Mbps", price: 7500, duration: "شهر" }
            ],
            owner: "سارة أحمد",
            contact: "+967 3 567 890"
        }
    ];

    // Store in localStorage for persistence
    localStorage.setItem('networks', JSON.stringify(networks));
}

// Event Listeners Setup
function setupEventListeners() {
    // Navigation
    setupNavigation();
    
    // Theme toggle
    document.getElementById('themeToggle').addEventListener('click', toggleTheme);
    
    // Login/Register modals
    setupAuthModals();
    
    // Search functionality
    document.getElementById('heroSearch').addEventListener('input', handleSearch);
    
    // Filters
    setupFilters();
    
    // Cart
    document.getElementById('cartIcon').addEventListener('click', openCartModal);
    
    // Load more button
    document.getElementById('loadMoreBtn').addEventListener('click', loadMoreNetworks);
    
    // Map markers
    setupMapMarkers();
    
    // Contact form
    setupContactForm();
}

// Navigation Setup
function setupNavigation() {
    // Mobile menu toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('active');
    });
    
    // Smooth scrolling for navigation links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
            
            // Update active link
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            link.classList.add('active');
            
            // Close mobile menu
            navMenu.classList.remove('active');
        });
    });
}

// Theme Management
function initializeTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);
}

function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeIcon(newTheme);
}

function updateThemeIcon(theme) {
    const themeIcon = document.querySelector('#themeToggle i');
    themeIcon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
}

// Authentication Modals
function setupAuthModals() {
    const loginBtn = document.getElementById('loginBtn');
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const closeLoginModal = document.getElementById('closeLoginModal');
    const closeRegisterModal = document.getElementById('closeRegisterModal');
    const showRegisterModal = document.getElementById('showRegisterModal');
    const showLoginModal = document.getElementById('showLoginModal');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const logoutBtn = document.getElementById('logoutBtn');
    
    // Open login modal
    loginBtn.addEventListener('click', () => {
        loginModal.style.display = 'block';
    });
    
    // Close modals
    closeLoginModal.addEventListener('click', () => {
        loginModal.style.display = 'none';
    });
    
    closeRegisterModal.addEventListener('click', () => {
        registerModal.style.display = 'none';
    });
    
    // Switch between modals
    showRegisterModal.addEventListener('click', (e) => {
        e.preventDefault();
        loginModal.style.display = 'none';
        registerModal.style.display = 'block';
    });
    
    showLoginModal.addEventListener('click', (e) => {
        e.preventDefault();
        registerModal.style.display = 'none';
        loginModal.style.display = 'block';
    });
    
    // Handle login
    loginForm.addEventListener('submit', handleLogin);
    
    // Handle registration
    registerForm.addEventListener('submit', handleRegister);
    
    // Handle logout
    logoutBtn.addEventListener('click', handleLogout);
    
    // Close modals when clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === loginModal) {
            loginModal.style.display = 'none';
        }
        if (e.target === registerModal) {
            registerModal.style.display = 'none';
        }
    });
}

// Authentication Functions
function handleLogin(e) {
    e.preventDefault();
    
    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;
    const role = document.getElementById('loginRole').value;
    
    // Mock authentication
    const user = {
        id: Date.now(),
        email: email,
        role: role,
        name: email.split('@')[0]
    };
    
    currentUser = user;
    localStorage.setItem('currentUser', JSON.stringify(user));
    
    updateUserInterface();
    document.getElementById('loginModal').style.display = 'none';
    
    showNotification('تم تسجيل الدخول بنجاح!', 'success');
}

function handleRegister(e) {
    e.preventDefault();
    
    const name = document.getElementById('registerName').value;
    const email = document.getElementById('registerEmail').value;
    const password = document.getElementById('registerPassword').value;
    const phone = document.getElementById('registerPhone').value;
    const area = document.getElementById('registerArea').value;
    const role = document.getElementById('registerRole').value;
    
    // Mock registration
    const user = {
        id: Date.now(),
        name: name,
        email: email,
        phone: phone,
        area: area,
        role: role
    };
    
    currentUser = user;
    localStorage.setItem('currentUser', JSON.stringify(user));
    
    updateUserInterface();
    document.getElementById('registerModal').style.display = 'none';
    
    showNotification('تم إنشاء الحساب بنجاح!', 'success');
}

function handleLogout() {
    currentUser = null;
    localStorage.removeItem('currentUser');
    updateUserInterface();
    showNotification('تم تسجيل الخروج بنجاح!', 'info');
}

function checkUserSession() {
    const savedUser = localStorage.getItem('currentUser');
    if (savedUser) {
        currentUser = JSON.parse(savedUser);
        updateUserInterface();
    }
}

function updateUserInterface() {
    const loginBtn = document.getElementById('loginBtn');
    const userDropdown = document.getElementById('userDropdown');
    const userName = document.getElementById('userName');
    const dashboardLink = document.getElementById('dashboardLink');
    
    if (currentUser) {
        loginBtn.style.display = 'none';
        userDropdown.style.display = 'block';
        userName.textContent = currentUser.name || currentUser.email;
        
        // Set dashboard link based on role
        if (currentUser.role === 'admin') {
            dashboardLink.textContent = 'لوحة الإدارة';
            dashboardLink.href = 'admin.html';
        } else if (currentUser.role === 'owner') {
            dashboardLink.textContent = 'لوحة الشبكة';
            dashboardLink.href = 'owner.html';
        } else {
            dashboardLink.textContent = 'حسابي';
            dashboardLink.href = '#profile';
        }
    } else {
        loginBtn.style.display = 'block';
        userDropdown.style.display = 'none';
    }
}

// Network Loading and Display
function loadNetworks(page = 1) {
    const networksGrid = document.getElementById('networksGrid');
    const startIndex = (page - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const networksToShow = networks.slice(startIndex, endIndex);
    
    if (page === 1) {
        networksGrid.innerHTML = '';
    }
    
    networksToShow.forEach(network => {
        const networkCard = createNetworkCard(network);
        networksGrid.appendChild(networkCard);
    });
    
    // Update load more button visibility
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    if (endIndex >= networks.length) {
        loadMoreBtn.style.display = 'none';
    } else {
        loadMoreBtn.style.display = 'block';
    }
}

function createNetworkCard(network) {
    const card = document.createElement('div');
    card.className = 'network-card fade-in';
    card.onclick = () => openNetworkDetails(network.id);
    
    const stars = '★'.repeat(Math.floor(network.rating)) + '☆'.repeat(5 - Math.floor(network.rating));
    
    card.innerHTML = `
        <div class="network-image">
            <i class="fas fa-wifi"></i>
        </div>
        <div class="network-content">
            <div class="network-header">
                <div>
                    <h3 class="network-title">${network.name}</h3>
                    <p class="network-area">${network.area}</p>
                </div>
                <div class="network-rating">
                    <span class="stars">${stars}</span>
                    <span>${network.rating}</span>
                </div>
            </div>
            <p class="network-description">${network.description}</p>
            <div class="network-features">
                ${network.features.map(feature => `<span class="feature-tag">${feature}</span>`).join('')}
            </div>
            <div class="network-footer">
                <div class="network-price">من ${Math.min(...network.plans.map(p => p.price))} ريال</div>
                <button class="view-plans-btn" onclick="event.stopPropagation(); openNetworkDetails(${network.id})">
                    عرض الباقات
                </button>
            </div>
        </div>
    `;
    
    return card;
}

function loadMoreNetworks() {
    currentPage++;
    loadNetworks(currentPage);
}

// Search and Filter Functions
function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    filterNetworks();
}

function setupFilters() {
    const filters = ['areaFilter', 'priceFilter', 'ratingFilter', 'speedFilter'];
    filters.forEach(filterId => {
        document.getElementById(filterId).addEventListener('change', filterNetworks);
    });
}

function filterNetworks() {
    const searchTerm = document.getElementById('heroSearch').value.toLowerCase();
    const areaFilter = document.getElementById('areaFilter').value;
    const priceFilter = document.getElementById('priceFilter').value;
    const ratingFilter = document.getElementById('ratingFilter').value;
    const speedFilter = document.getElementById('speedFilter').value;
    
    let filteredNetworks = networks.filter(network => {
        // Search filter
        const matchesSearch = network.name.toLowerCase().includes(searchTerm) ||
                            network.area.toLowerCase().includes(searchTerm) ||
                            network.description.toLowerCase().includes(searchTerm);
        
        // Area filter
        const matchesArea = !areaFilter || network.area === areaFilter;
        
        // Price filter
        let matchesPrice = true;
        if (priceFilter) {
            const minPrice = Math.min(...network.plans.map(p => p.price));
            switch (priceFilter) {
                case 'low':
                    matchesPrice = minPrice < 5000;
                    break;
                case 'medium':
                    matchesPrice = minPrice >= 5000 && minPrice <= 10000;
                    break;
                case 'high':
                    matchesPrice = minPrice > 10000;
                    break;
            }
        }
        
        // Rating filter
        const matchesRating = !ratingFilter || network.rating >= parseFloat(ratingFilter);
        
        // Speed filter (simplified)
        let matchesSpeed = true;
        if (speedFilter) {
            const maxSpeed = Math.max(...network.plans.map(p => parseInt(p.speed)));
            switch (speedFilter) {
                case 'basic':
                    matchesSpeed = maxSpeed <= 10;
                    break;
                case 'standard':
                    matchesSpeed = maxSpeed > 10 && maxSpeed <= 50;
                    break;
                case 'premium':
                    matchesSpeed = maxSpeed > 50;
                    break;
            }
        }
        
        return matchesSearch && matchesArea && matchesPrice && matchesRating && matchesSpeed;
    });
    
    // Display filtered networks
    const networksGrid = document.getElementById('networksGrid');
    networksGrid.innerHTML = '';
    
    if (filteredNetworks.length === 0) {
        networksGrid.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                <i class="fas fa-search" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                <h3>لم يتم العثور على شبكات</h3>
                <p>جرب تغيير معايير البحث أو الفلاتر</p>
            </div>
        `;
    } else {
        filteredNetworks.forEach(network => {
            const networkCard = createNetworkCard(network);
            networksGrid.appendChild(networkCard);
        });
    }
    
    // Hide load more button when filtering
    document.getElementById('loadMoreBtn').style.display = 'none';
}

// Network Details Modal
function openNetworkDetails(networkId) {
    const network = networks.find(n => n.id === networkId);
    if (!network) return;
    
    const modal = document.getElementById('networkModal');
    const detailsContainer = document.getElementById('networkDetails');
    
    const stars = '★'.repeat(Math.floor(network.rating)) + '☆'.repeat(5 - Math.floor(network.rating));
    
    detailsContainer.innerHTML = `
        <div class="network-details-header">
            <div class="network-details-image">
                <i class="fas fa-wifi"></i>
            </div>
            <div class="network-details-info">
                <h2>${network.name}</h2>
                <p class="network-area"><i class="fas fa-map-marker-alt"></i> ${network.area}</p>
                <div class="network-rating">
                    <span class="stars">${stars}</span>
                    <span>${network.rating} (${network.reviews} تقييم)</span>
                </div>
                <p class="network-description">${network.description}</p>
                <div class="network-features">
                    ${network.features.map(feature => `<span class="feature-tag">${feature}</span>`).join('')}
                </div>
            </div>
        </div>
        
        <div class="network-plans">
            <h3>الباقات المتاحة</h3>
            <div class="plans-grid">
                ${network.plans.map(plan => `
                    <div class="plan-card">
                        <h4>${plan.name}</h4>
                        <div class="plan-speed">${plan.speed}</div>
                        <div class="plan-price">${plan.price} ريال / ${plan.duration}</div>
                        <button class="add-to-cart-btn" onclick="addToCart(${network.id}, ${plan.id})">
                            إضافة للسلة
                        </button>
                    </div>
                `).join('')}
            </div>
        </div>
        
        <div class="network-contact">
            <h3>معلومات الاتصال</h3>
            <p><strong>صاحب الشبكة:</strong> ${network.owner}</p>
            <p><strong>الهاتف:</strong> ${network.contact}</p>
        </div>
        
        <div class="network-reviews">
            <h3>التقييمات والمراجعات</h3>
            <div class="reviews-list">
                <div class="review-item">
                    <div class="review-header">
                        <strong>أحمد محمد</strong>
                        <span class="review-stars">★★★★★</span>
                    </div>
                    <p>خدمة ممتازة وسرعة عالية، أنصح بها بشدة</p>
                </div>
                <div class="review-item">
                    <div class="review-header">
                        <strong>فاطمة علي</strong>
                        <span class="review-stars">★★★★☆</span>
                    </div>
                    <p>جيدة جداً ولكن يمكن تحسين خدمة العملاء</p>
                </div>
            </div>
        </div>
    `;
    
    modal.style.display = 'block';
    
    // Close modal event
    document.getElementById('closeNetworkModal').onclick = () => {
        modal.style.display = 'none';
    };
    
    window.onclick = (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    };
}

// Shopping Cart Functions
function addToCart(networkId, planId) {
    const network = networks.find(n => n.id === networkId);
    const plan = network.plans.find(p => p.id === planId);
    
    const cartItem = {
        id: Date.now(),
        networkId: networkId,
        planId: planId,
        networkName: network.name,
        planName: plan.name,
        speed: plan.speed,
        price: plan.price,
        duration: plan.duration,
        quantity: 1
    };
    
    // Check if item already exists in cart
    const existingItem = cart.find(item => item.networkId === networkId && item.planId === planId);
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push(cartItem);
    }
    
    updateCartDisplay();
    saveCart();
    showNotification('تم إضافة الباقة للسلة!', 'success');
}

function removeFromCart(itemId) {
    cart = cart.filter(item => item.id !== itemId);
    updateCartDisplay();
    saveCart();
    displayCartItems();
}

function updateCartDisplay() {
    const cartCount = document.getElementById('cartCount');
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCount.textContent = totalItems;
}

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function loadCart() {
    const savedCart = localStorage.getItem('cart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCartDisplay();
    }
}

function openCartModal() {
    const modal = document.getElementById('cartModal');
    modal.style.display = 'block';
    displayCartItems();
    
    // Close modal event
    document.getElementById('closeCartModal').onclick = () => {
        modal.style.display = 'none';
    };
}

function displayCartItems() {
    const cartItemsContainer = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div class="empty-cart">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: var(--text-muted);"></i>
                <h3>السلة فارغة</h3>
                <p>لم تقم بإضافة أي باقات بعد</p>
            </div>
        `;
        cartTotal.textContent = '0';
        return;
    }
    
    cartItemsContainer.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div class="cart-item-info">
                <h4>${item.networkName}</h4>
                <p>${item.planName} - ${item.speed}</p>
                <span class="cart-item-price">${item.price} ريال / ${item.duration}</span>
            </div>
            <div class="cart-item-actions">
                <div class="quantity-controls">
                    <button onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                    <span>${item.quantity}</span>
                    <button onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                </div>
                <button class="remove-btn" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `).join('');
    
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    cartTotal.textContent = total.toLocaleString();
    
    // Setup checkout button
    document.getElementById('checkoutBtn').onclick = () => {
        if (!currentUser) {
            showNotification('يجب تسجيل الدخول أولاً', 'warning');
            document.getElementById('cartModal').style.display = 'none';
            document.getElementById('loginModal').style.display = 'block';
            return;
        }
        processCheckout();
    };
}

function updateQuantity(itemId, newQuantity) {
    if (newQuantity <= 0) {
        removeFromCart(itemId);
        return;
    }
    
    const item = cart.find(item => item.id === itemId);
    if (item) {
        item.quantity = newQuantity;
        updateCartDisplay();
        saveCart();
        displayCartItems();
    }
}

// Checkout Process
function processCheckout() {
    if (cart.length === 0) {
        showNotification('السلة فارغة!', 'warning');
        return;
    }
    
    // Mock payment process
    showLoadingSpinner();
    
    setTimeout(() => {
        hideLoadingSpinner();
        
        // Create order
        const order = {
            id: Date.now(),
            userId: currentUser.id,
            items: [...cart],
            total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
            date: new Date().toISOString(),
            status: 'completed'
        };
        
        // Save order (mock)
        const orders = JSON.parse(localStorage.getItem('orders') || '[]');
        orders.push(order);
        localStorage.setItem('orders', JSON.stringify(orders));
        
        // Clear cart
        cart = [];
        updateCartDisplay();
        saveCart();
        
        // Close cart modal
        document.getElementById('cartModal').style.display = 'none';
        
        // Show success message and generate invoice
        showNotification('تم الدفع بنجاح! سيتم إرسال الفاتورة قريباً', 'success');
        generateInvoice(order);
        
    }, 2000);
}

// Invoice Generation (Mock)
function generateInvoice(order) {
    // This would typically generate a PDF invoice
    // For now, we'll just show a confirmation
    console.log('Invoice generated for order:', order);
    
    // Mock invoice display
    setTimeout(() => {
        alert(`فاتورة رقم: ${order.id}\nالمجموع: ${order.total} ريال\nتاريخ الطلب: ${new Date(order.date).toLocaleDateString('ar')}`);
    }, 1000);
}

// Map Functionality
function setupMapMarkers() {
    const markers = document.querySelectorAll('.marker');
    markers.forEach(marker => {
        marker.addEventListener('click', () => {
            const networkId = parseInt(marker.dataset.network);
            openNetworkDetails(networkId);
        });
    });
}

// Contact Form
function setupContactForm() {
    const contactForm = document.querySelector('.contact-form');
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Mock form submission
        showLoadingSpinner();
        
        setTimeout(() => {
            hideLoadingSpinner();
            showNotification('تم إرسال رسالتك بنجاح! سنتواصل معك قريباً', 'success');
            contactForm.reset();
        }, 1500);
    });
}

// Utility Functions
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${getNotificationIcon(type)}"></i>
        <span>${message}</span>
        <button class="notification-close">&times;</button>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: var(--bg-primary);
        color: var(--text-primary);
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-heavy);
        border-left: 4px solid ${getNotificationColor(type)};
        z-index: 3000;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        max-width: 400px;
        animation: slideInRight 0.3s ease-out;
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
    
    // Manual close
    notification.querySelector('.notification-close').addEventListener('click', () => {
        notification.remove();
    });
}

function getNotificationIcon(type) {
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    return icons[type] || 'info-circle';
}

function getNotificationColor(type) {
    const colors = {
        success: '#22c55e',
        error: '#ef4444',
        warning: '#f59e0b',
        info: '#3b82f6'
    };
    return colors[type] || '#3b82f6';
}

function showLoadingSpinner() {
    document.getElementById('loadingSpinner').style.display = 'flex';
}

function hideLoadingSpinner() {
    document.getElementById('loadingSpinner').style.display = 'none';
}

// Initialize cart on load
loadCart();

// Add CSS for notifications
const notificationStyles = document.createElement('style');
notificationStyles.textContent = `
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .notification-close {
        background: none;
        border: none;
        color: var(--text-secondary);
        cursor: pointer;
        font-size: 1.2rem;
        margin-left: auto;
    }
    
    .notification-close:hover {
        color: var(--text-primary);
    }
    
    .empty-cart {
        text-align: center;
        padding: 2rem;
        color: var(--text-secondary);
    }
    
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
    }
    
    .cart-item-info h4 {
        margin-bottom: 0.5rem;
        color: var(--text-primary);
    }
    
    .cart-item-info p {
        color: var(--text-secondary);
        margin-bottom: 0.5rem;
    }
    
    .cart-item-price {
        font-weight: 600;
        color: var(--primary-color);
    }
    
    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .quantity-controls button {
        width: 30px;
        height: 30px;
        border: 1px solid var(--border-color);
        background: var(--bg-secondary);
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .remove-btn {
        background: var(--danger-color);
        color: white;
        border: none;
        padding: 0.5rem;
        border-radius: var(--radius-sm);
        cursor: pointer;
    }
    
    .checkout-btn {
        width: 100%;
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 1rem;
        border-radius: var(--radius-md);
        cursor: pointer;
        font-weight: 600;
        font-size: 1.1rem;
        margin-top: 1rem;
    }
    
    .checkout-btn:hover {
        background: var(--primary-dark);
    }
    
    .network-details-header {
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .network-details-image {
        width: 200px;
        height: 150px;
        background: var(--gradient-accent);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }
    
    .network-details-info {
        flex: 1;
    }
    
    .plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }
    
    .plan-card {
        background: var(--bg-secondary);
        padding: 1.5rem;
        border-radius: var(--radius-lg);
        text-align: center;
    }
    
    .plan-speed {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--primary-color);
        margin: 1rem 0;
    }
    
    .plan-price {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .add-to-cart-btn {
        background: var(--secondary-color);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-full);
        cursor: pointer;
        font-weight: 600;
        width: 100%;
    }
    
    .add-to-cart-btn:hover {
        background: #059669;
    }
    
    .network-contact,
    .network-reviews {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border-color);
    }
    
    .reviews-list {
        margin-top: 1rem;
    }
    
    .review-item {
        background: var(--bg-secondary);
        padding: 1rem;
        border-radius: var(--radius-md);
        margin-bottom: 1rem;
    }
    
    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .review-stars {
        color: var(--accent-color);
    }
`;

document.head.appendChild(notificationStyles);