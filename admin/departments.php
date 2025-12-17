<?php
require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('../login/');
}

// Check admin permissions
if (!is_admin()) {
    show_error("You do not have permission to access this page");
    redirect('../employee/dashboard.php');
}

$conn = connect_db();

// Add new department
if (isset($_POST['add_department'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name == "") {
        show_error("Department name is required");
    } else {
        $stmt = $conn->prepare("INSERT INTO departments (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        $stmt->execute();
        $stmt->close();

        show_success("Department added successfully");
    }

    redirect('departments.php');
}

// Delete department
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    show_success("Department deleted successfully");
    redirect('departments.php');
}

// Fetch departments
$result = $conn->query("SELECT * FROM departments ORDER BY id DESC");
$departments = $result->fetch_all(MYSQLI_ASSOC);

close_db($conn);

$page_title = "Departments Management";
include '../includes/header.php';
?>

<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-building"></i> Departments Management</h3>

    <?php display_messages(); ?>

    <div class="card shadow-sm mb-4">
       <div class="card-header">
            <h5>Add New Department</h5>
        </div>
        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Department Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>

                <button type="submit" name="add_department" class="btn btn-success">
                    Add Department
                </button>

            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5>All Departments</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Department Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($departments as $dep): ?>
                    <tr>
                        <td><?= $dep['id'] ?></td>
                        <td><?= htmlspecialchars($dep['name']) ?></td>
                        <td><?= htmlspecialchars($dep['description']) ?></td>

                        <td>
                            <a href="departments.php?delete=<?= $dep['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this department?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>