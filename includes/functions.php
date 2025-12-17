<?php
/**
 * ملف الدوال المساعدة
 * نظام إدارة الحضور والانصراف الإلكتروني
 */

require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../config/database.php';

/* =======================
   بدء الجلسة
======================= */
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params(SESSION_LIFETIME);
    session_start();
}

/* =======================
   التحقق من تسجيل الدخول
======================= */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function is_role($role) {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function is_admin() {
    return is_role('admin');
}

function is_employee() {
    return is_role('employee');
}

/* =======================
   إعادة التوجيه (مهم)
======================= */
function redirect($url) {
    if (!headers_sent()) {
        header("Location: $url");
        exit;
    }
}

/* =======================
   الرسائل
======================= */
function show_success($msg) { $_SESSION['success'] = $msg; }
function show_error($msg)   { $_SESSION['error']   = $msg; }
function show_warning($msg) { $_SESSION['warning'] = $msg; }
function show_info($msg)    { $_SESSION['info']    = $msg; }

function display_messages() {
    $types = [
        'success' => 'success',
        'error'   => 'danger',
        'warning' => 'warning',
        'info'    => 'info'
    ];

    foreach ($types as $key => $class) {
        if (!empty($_SESSION[$key])) {
            echo '<div class="alert alert-'.$class.' alert-dismissible fade show">';
            echo htmlspecialchars($_SESSION[$key]);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            echo '</div>';
            unset($_SESSION[$key]);
        }
    }
}

/* =======================
   المستخدم الحالي
======================= */
function current_user() {
    if (!is_logged_in()) return null;

    $conn = connect_db();
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    close_db($conn);

    return $user;
}

/* =======================
   تسجيل الدخول
======================= */
function login($email, $password) {
    $conn = connect_db();

    $stmt = $conn->prepare("
        SELECT id, name, email, password, role, department_id
        FROM employees
        WHERE email = ? AND status = 'active'
    ");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['name']     = $user['name'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['department_id'] = $user['department_id'];

            $stmt->close();
            close_db($conn);
            return true;
        }
    }

    $stmt->close();
    close_db($conn);
    return false;
}

/* =======================
   تسجيل الخروج
======================= */
function logout() {
    session_unset();
    session_destroy();

    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    redirect(BASE_URL . 'login.php');
}


/**
 * تسجيل العمليات في النظام (سجل النشاطات)
 */
function log_action($user_id, $action, $details = '') {
    $conn = connect_db();

    if (!$conn) {
        return false;
    }

    $stmt = $conn->prepare("
        INSERT INTO audit_logs (user_id, action, details, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        return false;
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    $stmt->bind_param(
        "issss",
        $user_id,
        $action,
        $details,
        $ip,
        $agent
    );

    $stmt->execute();
    $stmt->close();
    close_db($conn);

    return true;
}

