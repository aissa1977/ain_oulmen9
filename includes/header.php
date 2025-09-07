<?php
// جلب معلومات المسؤول إذا كان مسجلاً دخوله
$user_greeting = "مرحباً بك";
$user_role = "زائر";
$avatar_icon = "user";
$avatar_class = "";

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    $user_greeting = "لوحة التحكم";
    $user_role = "مسؤول";
    $avatar_icon = "user-shield";
    $avatar_class = "admin-avatar";
}
?>
<!-- Header -->
<header>
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h1>منصة مقاطعة عين ولمان9 التربوية</h1>
            </div>
            <div class="admin-info">
                <div class="user-details">
                    <h3 id="userGreeting"><?php echo $user_greeting; ?></h3>
                    <p id="userRole"><?php echo $user_role; ?></p>
                </div>
                <div class="admin-avatar <?php echo $avatar_class; ?>" id="userAvatar">
                    <i class="fas fa-<?php echo $avatar_icon; ?>"></i>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Navigation -->
<nav>
    <div class="container">
        <ul class="nav-links">
            <li>
                <a href="index.php" class="<?php echo (!isset($_GET['form']) || $_GET['form'] === 'main') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> الرئيسية
                </a>
            </li>
            <li>
                <a href="index.php?form=teacher" class="<?php echo (isset($_GET['form']) && $_GET['form'] === 'teacher') ? 'active' : ''; ?>">
                    <i class="fas fa-user-edit"></i> بيانات الأساتذة
                </a>
            </li>
            <li>
                <a href="index.php?form=school" class="<?php echo (isset($_GET['form']) && $_GET['form'] === 'school') ? 'active' : ''; ?>">
                    <i class="fas fa-school"></i> بيانات المدارس
                </a>
            </li>
            <li>
                <a href="admin/login.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'login.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user-shield"></i> الدخول كمسؤول
                </a>
            </li>
            <li>
                <a href="index.php?form=contact" class="<?php echo (isset($_GET['form']) && $_GET['form'] === 'contact') ? 'active' : ''; ?>">
                    <i class="fas fa-phone"></i> اتصل بنا
                </a>
            </li>
            
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
            <li>
                <a href="admin/dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> لوحة التحكم
                </a>
            </li>
            <li>
                <form action="admin/logout.php" method="POST" style="display: inline;">
                    <button type="submit" class="nav-logout-btn">
                        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                    </button>
                </form>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<style>
.nav-logout-btn {
    background: none;
    border: none;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: var(--border-radius);
    transition: var(--transition);
    font-weight: 500;
    font-family: inherit;
    font-size: inherit;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.nav-logout-btn:hover {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.admin-avatar.admin-avatar {
    background: linear-gradient(135deg, var(--success), #00b4db) !important;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: var(--shadow-md);
    }
    50% {
        transform: scale(1.1);
        box-shadow: var(--shadow-lg);
    }
}

/* تحسينات للعرض على الجوال */
@media (max-width: 768px) {
    .nav-links {
        flex-direction: column;
        gap: 5px;
    }
    
    .nav-links li {
        margin: 2px 0;
    }
    
    .nav-links a,
    .nav-logout-btn {
        padding: 10px 15px;
        font-size: 0.9rem;
        width: 100%;
        text-align: center;
        justify-content: center;
    }
    
    .header-content {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .admin-info {
        margin: 0 auto;
    }
}
</style>

<script>
// تحديث معلومات المستخدم ديناميكياً
function updateUserInfo(greeting, role, type) {
    const userGreeting = document.getElementById('userGreeting');
    const userRole = document.getElementById('userRole');
    const userAvatar = document.getElementById('userAvatar');
    
    if (userGreeting) userGreeting.textContent = greeting;
    if (userRole) userRole.textContent = role;
    
    if (userAvatar) {
        // إزالة جميع classes السابقة
        userAvatar.className = 'admin-avatar';
        
        // تغيير الأيقونة
        const icon = userAvatar.querySelector('i');
        if (icon) {
            icon.className = type === 'admin' ? 'fas fa-user-shield' : 'fas fa-user';
        }
        
        // إضافة class للمسؤول
        if (type === 'admin') {
            userAvatar.classList.add('admin-avatar');
        }
    }
}

// تحديث التنقل النشط
function updateActiveNav() {
    const currentPage = window.location.pathname;
    const urlParams = new URLSearchParams(window.location.search);
    const formType = urlParams.get('form');
    
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(link => {
        link.classList.remove('active');
        
        // التحقق من الصفحة الحالية
        if (link.href.includes(currentPage)) {
            if (currentPage.includes('index.php')) {
                if (formType === link.getAttribute('href').split('form=')[1]) {
                    link.classList.add('active');
                } else if (!formType && link.href.includes('index.php') && !link.href.includes('form=')) {
                    link.classList.add('active');
                }
            } else {
                link.classList.add('active');
            }
        }
    });
}

// تحديث عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    updateActiveNav();
    
    // إذا كان مسؤولاً، تحديث المعلومات
    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
    updateUserInfo('لوحة التحكم', 'مسؤول', 'admin');
    <?php endif; ?>
});

// إظهار إشعارات إذا وجدت
<?php if (isset($_GET['message']) && isset($_GET['type'])): ?>
document.addEventListener('DOMContentLoaded', function() {
    showNotification('<?php echo $_GET['message']; ?>', '<?php echo $_GET['type']; ?>');
});
<?php endif; ?>

// دالة إظهار الإشعارات
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? 'var(--success)' : type === 'error' ? 'var(--danger)' : 'var(--primary)'};
        color: white;
        padding: 15px 20px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-lg);
        z-index: 1001;
        animation: slideInLeft 0.5s ease-out;
        max-width: 300px;
        font-weight: 500;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'fadeInUp 0.5s ease-out reverse';
        setTimeout(() => notification.remove(), 500);
    }, 3000);
}
</script>