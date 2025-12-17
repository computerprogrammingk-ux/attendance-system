<?php
/**
 * Helper functions and basic tools file
 */

// Function to sanitize input
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Function to validate an email address
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Function to hash a password
function hashPassword($password) {
    return password_hash($password, PASSWORD_HASH_ALGO, PASSWORD_HASH_OPTIONS);
}

// Function to verify a password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Function to format a date in English
function formatDate($date, $format = 'j F Y') {
    if (!$date) {
        return '-';
    }
    
    $timestamp = strtotime($date);
    return date($format, $timestamp);
}

// Function to format time
function formatTime($time) {
    if (!$time) {
        return '-';
    }
    return date('H:i', strtotime($time));
}

// Function to get the number of days in a month
function getDaysInMonth($month, $year) {
    return cal_days_in_month(CAL_GREGORIAN, $month, $year);
}

// Function to get the first day of the month
function getFirstDayOfMonth($month, $year) {
    return date('N', strtotime("$year-$month-01"));
}

// Function to calculate the difference between two dates in days
function dateDifference($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $interval = $start->diff($end);
    return $interval->days + 1;
}

// Function to check if a day is a weekend
function isWeekend($date) {
    $dayOfWeek = date('N', strtotime($date));
    return $dayOfWeek >= 6; // Friday and Saturday
}

// Function to get the attendance status label in English
function getAttendanceStatusLabel($status) {
    $statuses = [
        'present' => 'Present',
        'absent' => 'Absent',
        'late' => 'Late',
        'half_day' => 'Half Day'
    ];
    
    return $statuses[$status] ?? $status;
}

// Function to get the leave status label in English
function getLeaveStatusLabel($status) {
    $statuses = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected'
    ];
    
    return $statuses[$status] ?? $status;
}

// Function to get the leave status color
function getLeaveStatusColor($status) {
    $colors = [
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger'
    ];
    
    return $colors[$status] ?? 'secondary';
}

// Function to get the attendance status color
function getAttendanceStatusColor($status) {
    $colors = [
        'present' => 'success',
        'absent' => 'danger',
        'late' => 'warning',
        'half_day' => 'info'
    ];
    
    return $colors[$status] ?? 'secondary';
}

// Function to log actions (Audit Log)
function logAction($action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
    global $pdo;
    
    if (!isLoggedIn()) {
        return;
    }
    
    try {
        $stmt = $pdo->prepare('
            INSERT INTO audit_logs 
            (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');
        
        $stmt->execute([
            $_SESSION['user_id'],
            $action,
            $tableName,
            $recordId,
            json_encode($oldValues),
            json_encode($newValues),
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (Exception $e) {
        // Ignore errors in logging actions
    }
}

// Function to get employee statistics
function getEmployeeStats($employeeId, $month = null, $year = null) {
    global $pdo;
    
    if (!$month) {
        $month = date('m');
    }
    if (!$year) {
        $year = date('Y');
    }
    
    $stmt = $pdo->prepare('
        SELECT 
            COUNT(*) as total_days,
            SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) as present_days,
            SUM(CASE WHEN status = "absent" THEN 1 ELSE 0 END) as absent_days,
            SUM(CASE WHEN status = "late" THEN 1 ELSE 0 END) as late_days
        FROM attendance
        WHERE employee_id = ? 
        AND MONTH(date) = ? 
        AND YEAR(date) = ?
    ');
    
    $stmt->execute([$employeeId, $month, $year]);
    return $stmt->fetch();
}

// Function to get the count of pending leaves
function getPendingLeavesCount() {
    global $pdo;
    
    $stmt = $pdo->prepare('
        SELECT COUNT(*) as count 
        FROM leaves 
        WHERE status = "pending"
    ');
    
    $stmt->execute();
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

// Function to get the count of employees present today
function getTodayPresentCount() {
    global $pdo;
    
    $today = date('Y-m-d');
    $stmt = $pdo->prepare('
        SELECT COUNT(*) as count 
        FROM attendance 
        WHERE date = ? AND status IN ("present", "late")
    ');
    
    $stmt->execute([$today]);
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

// Function to get the count of employees absent today
function getTodayAbsentCount() {
    global $pdo;
    
    $today = date('Y-m-d');
    $stmt = $pdo->prepare('
        SELECT COUNT(*) as count 
        FROM attendance 
        WHERE date = ? AND status = "absent"
    ');
    
    $stmt->execute([$today]);
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

// Function to get the total number of employees
function getTotalEmployees() {
    global $pdo;
    
    $stmt = $pdo->prepare('
        SELECT COUNT(*) as count 
        FROM employees 
        WHERE status = "active"
    ');
    
    $stmt->execute();
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

// Function to send a JSON error response
function sendJsonError($message, $statusCode = 400) {
    http_response_code($statusCode  );
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

// Function to send a JSON success response
function sendJsonSuccess($data = null, $message = 'Success') {
    http_response_code(200  );
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'message' => $message, 'data' => $data]);
    exit;
}

// Function to verify a CSRF Token
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && $_SESSION['csrf_token'] === $token;
}

// Function to generate a CSRF Token
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Function to get the CSRF Token
function getCsrfToken() {
    return generateCsrfToken();
}

// Function to format numbers (remains as is, as it converts to Arabic numerals)
function formatNumberArabic($number) {
    $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($english, $arabic, (string)$number);
}

// Function to get a percentage
function getPercentage($value, $total) {
    if ($total == 0) {
        return 0;
    }
    return round(($value / $total) * 100, 2);
}
?>
