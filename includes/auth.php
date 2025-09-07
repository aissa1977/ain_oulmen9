<?php
// دالة التحقق من تسجيل دخول المسؤول
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// دالة التحقق من الصلاحيات
function require_admin_auth() {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit();
    }
}

// دالة تسجيل الدخول
function admin_login($username, $password) {
    global $conn;
    
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        if (password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            return true;
        }
    }
    
    return false;
}

// دالة تسجيل الخروج
function admin_logout() {
    session_unset();
    session_destroy();
    session_start();
}

// دالة الحصول على معلومات المسؤول
function get_admin_info() {
    if (!is_admin_logged_in()) {
        return null;
    }
    
    global $conn;
    $admin_id = $_SESSION['admin_id'];
    
    $sql = "SELECT * FROM admins WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

// دالة تغيير كلمة المرور
function change_admin_password($current_password, $new_password) {
    if (!is_admin_logged_in()) {
        return false;
    }
    
    global $conn;
    $admin_id = $_SESSION['admin_id'];
    
    // التحقق من كلمة المرور الحالية
    $sql = "SELECT password_hash FROM admins WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    if (!password_verify($current_password, $admin['password_hash'])) {
        return false;
    }
    
    // تغيير كلمة المرور
    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE admins SET password_hash = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_password_hash, $admin_id);
    
    return $stmt->execute();
}
?>