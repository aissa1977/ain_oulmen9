<?php
session_start();
require_once '../config.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../process.php';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول المسؤول - منصة مقاطعة عين ولمان9</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* أنماط CSS الخاصة بصفحة التسجيل */
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        
        .login-header {
            margin-bottom: 2rem;
        }
        
        .login-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <h2>🔐 الدخول كمسؤول</h2>
            <p>أدخل كلمة مرور المسؤول للوصول إلى لوحة التحكم</p>
        </div>
        
        <form id="adminLoginForm" method="POST">
            <input type="hidden" name="form_type" value="admin_login">
            
            <div class="form-group">
                <label>كلمة مرور المسؤول <span class="required">*</span></label>
                <input type="password" id="adminPassword" name="adminPassword" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success btn-large">
                    <i class="fas fa-sign-in-alt"></i> دخول
                </button>
                <a href="../index.php" class="btn btn-secondary btn-large">
                    <i class="fas fa-times"></i> إلغاء
                </a>
            </div>
        </form>
    </div>

    <script>
        // معالجة تسجيل الدخول
        document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<div class="loading"></div> جاري التحقق...';
            submitBtn.disabled = true;
            
            try {
                const response = await fetch('../process.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    alert(result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('حدث خطأ أثناء الاتصال بالخادم');
            }
            
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    </script>
</body>
</html>