<?php
/**
 * ملف تكوين قاعدة البيانات
 * نظام إدارة الحضور والانصراف الإلكتروني
 */

if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'attendance_system');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}

// مسار المشروع
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/attendance_system/');
}

// إعدادات الجلسة
if (!defined('SESSION_NAME')) {
    define('SESSION_NAME', 'attendance_session');
}
if (!defined('SESSION_LIFETIME')) {
    define('SESSION_LIFETIME', 3600);
}

// الصور
if (!defined('PROFILE_PICTURE_DIR')) {
    define('PROFILE_PICTURE_DIR', __DIR__ . '/../assets/images/profiles/');
}
if (!defined('PROFILE_PICTURE_URL')) {
    define('PROFILE_PICTURE_URL', BASE_URL . 'assets/images/profiles/');
}
if (!defined('MAX_PROFILE_PICTURE_SIZE')) {
    define('MAX_PROFILE_PICTURE_SIZE', 2 * 1024 * 1024);
}
