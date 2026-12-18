<?php
session_start();
require_once 'db.php';

// Jika sudah log masuk, terus ke dashboard
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: my_dashboard.php");
    }
    exit();
}

// Jana CSRF token (sama seperti Member 5)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid security token. Please refresh and try again.";
    } else {
        $full_name = trim($_POST['full_name']);
        $matric_no = strtoupper(trim($_POST['matric_no']));
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if (empty($full_name) || empty($matric_no) || empty($email) || empty($password)) {
            $error = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            // Semak jika e-mel atau no. matrik sudah wujud
            $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? OR matric_no = ?");
            $stmt->bind_param("ss", $email, $matric_no);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "Email or Matric Number is already registered.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert = $conn->prepare("INSERT INTO users (full_name, matric_no, email, password) VALUES (?, ?, ?, ?)");
                $insert->bind_param("ssss", $full_name, $matric_no, $email, $hashed_password);

                if ($insert->execute()) {
                    $success = "Registration successful! <a href='login.php'>Click here to login</a>.";
                } else {
                    $error = "Database error during registration. Please try again.";
                }
                $insert->close();
            }
            $stmt->close();
        }
    }
}
?>

<?php include 'header.php'; ?>

<main id="main-content" class="container">
    <h1>Student Registration</h1>
    <p>Create an account to share your campus stories and contribute to SDG 9.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success" role="status"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="register.php" method="POST" class="form-card">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" required maxlength="100" placeholder="e.g., Ahmad Bin Ali">
        </div>

        <div class="form-group">
            <label for="matric_no">Matric Number *</label>
            <input type="text" id="matric_no" name="matric_no" required maxlength="20" placeholder="e.g., AI230001">
        </div>

        <div class="form-group">
            <label for="email">Student Email *</label>
            <input type="email" id="email" name="email" required maxlength="100" placeholder="e.g., ai230001@student.uthm.edu.my">
        </div>

        <div class="form-group">
            <label for="password">Password (Min. 6 Characters) *</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="6" required>
        </div>

        <button type="submit" class="btn btn-primary">Register Account</button>
        <a href="login.php" class="btn btn-secondary">Already have an account? Login</a>
    </form>
</main>

<?php include 'footer.php'; ?>