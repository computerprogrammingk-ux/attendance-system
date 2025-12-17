<?php
require_once __DIR__ . '/includes/functions.php';

// إلغاء كل بيانات الجلسة
$_SESSION = [];

// حذف الكوكي
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// تدمير الجلسة
session_destroy();

// إعادة توجيه إجباري
header("Location: /attendance_system/login.php");
exit;
