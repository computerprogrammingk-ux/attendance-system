<?php
/**
 * User Registration Page (Self-Registration)
 */

// Include configuration and helper files
require_once '../config/database.php';
require_once '../includes/helpers.php';

// Check if user is already logged in
if (isLoggedIn()) {
    // If logged in, redirect to homepage
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Handle new account creation request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $jobId = sanitize($_POST['job_id'] ?? '');
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $jobTitle = sanitize($_POST['job_title'] ?? '');
    $departmentId = (int)($_POST['department_id'] ?? 0);
    $phone = sanitize($_POST['phone'] ?? '');
    
    // Default role for registered user is 'employee'
    $role = 'employee';
    $hireDate = date('Y-m-d'); // Hire date is registration date

    // Validate data
    if (empty($jobId) || empty($name) || empty($email) || empty($password) || empty($jobTitle) || $departmentId === 0) {
        $error = 'Please fill all required fields';
    } elseif (!isValidEmail($email)) {
        $error = 'Invalid email address';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        try {
            // Check if job ID already exists
            $stmt = $pdo->prepare('SELECT id FROM employees WHERE job_id = ?');
            $stmt->execute([$jobId]);
            if ($stmt->fetch()) {
                $error = 'Job ID already exists';
            } else {
                // Check if email already exists
                $stmt = $pdo->prepare('SELECT id FROM employees WHERE email = ?');
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Email already exists';
                } else {
                    // Insert new employee
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    
                    $stmt = $pdo->prepare('
                        INSERT INTO employees (job_id, name, email, password, job_title, department_id, role, phone, hire_date, status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "active")
                    ');
                    
                    $stmt->execute([
                        $jobId,
                        $name,
                        $email,
                        $hashedPassword,
                        $jobTitle,
                        $departmentId,
                        $role,
                        $phone,
                        $hireDate
                    ]);
                    
                    // Log action (if there's an admin logging system)
                    // Since this is self-registration, we won't log to admin logs
                    // logAction('New employee self-registration', 'employees', $pdo->lastInsertId());
                    
                    $success = 'Your account has been created successfully! You can now login.';
                    
                    // Clear form
                    $_POST = [];
                    
                    // Redirect to login page after successful registration
                    header('Refresh: 3; URL=login.php');
                }
            }
        } catch (Exception $e) {
            $error = 'An error occurred: ' . $e->getMessage();
        }
    }
}

// Get list of departments
$stmt = $pdo->prepare('SELECT id, name FROM departments ORDER BY name');
$stmt->execute([]);
$departments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register New Account - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Using same design as account creation page */
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .form-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: #1e293b;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #1e293b;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border-left: 4px solid #10b981;
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border-left: 4px solid #ef4444;
        }
        
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-direction: column; /* Stack buttons vertically */
        }
        
        .btn {
            flex: 1;
            padding: 0.75rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }
        
        .btn-secondary:hover {
            background: #e2e8f0;
        }
        
        .info-box {
            background: #f1f5f9;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-top: 1.5rem;
            font-size: 0.875rem;
            color: #64748b;
            line-height: 1.6;
        }
        
        .info-box strong {
            color: #1e293b;
        }
        
        .login-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #2563eb;
            text-decoration: none;
        }
        
        .login-link:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 600px) {
            .form-container {
                margin: 1rem;
                padding: 1.5rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div style="background: #f8fafc; min-height: 100vh; padding: 2rem 0;">
        <div class="form-container">
            <h1 class="form-title">📝 Register New Employee Account</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    ✕ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✓ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="job_id">Job ID *</label>
                        <input 
                            type="text" 
                            id="job_id" 
                            name="job_id" 
                            placeholder="Example: EMP005" 
                            value="<?php echo htmlspecialchars($_POST['job_id'] ?? ''); ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Employee Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            placeholder="Enter your full name" 
                            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                            required
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="employee@company.com" 
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required
                    >
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Enter a strong password" 
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Re-enter your password" 
                            required
                        >
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="job_title">Job Title *</label>
                        <input 
                            type="text" 
                            id="job_title" 
                            name="job_title" 
                            placeholder="Example: Web Developer" 
                            value="<?php echo htmlspecialchars($_POST['job_title'] ?? ''); ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="department_id">Department *</label>
                        <select id="department_id" name="department_id" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo ($_POST['department_id'] ?? '') == $dept['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number (Optional)</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        placeholder="0501234567" 
                        value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                    >
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">✓ Register Account</button>
                </div>
                
                <a href="login.php" class="login-link">Already have an account? Login</a>
            </form>
            
            <div class="info-box">
                <strong>💡 Note:</strong><br>
                • Your account will be registered with "Regular Employee" role by default.<br>
                • Job ID and Email must be unique.
            </div>
        </div>
    </div>
</body>
</html>