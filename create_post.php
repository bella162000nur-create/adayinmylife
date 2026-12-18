<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$cat_result = $conn->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid security token. Please refresh and try again.";
    } else {
        $user_id = intval($_SESSION['user_id']);
        $category_id = intval($_POST['category_id']);
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        $alt_text = trim($_POST['alt_text']);

        if (empty($title) || empty($content) || empty($alt_text) || $category_id <= 0) {
            $error = "All fields including image Alt Text are required.";
        } elseif (strlen($title) > 150) {
            $error = "Title must not exceed 150 characters.";
        } elseif (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $detected_mime = finfo_file($finfo, $_FILES['cover_image']['tmp_name']);
            finfo_close($finfo);

            $file_size = $_FILES['cover_image']['size'];

            if (!in_array($detected_mime, $allowed_mimes)) {
                $error = "Invalid file format. Only JPG, PNG, and WEBP are permitted.";
            } elseif ($file_size > 1572864) {
                $error = "File size exceeds 1.5MB limit for low-bandwidth optimization (SDG 9).";
            } else {
                $upload_dir = "uploads/";
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $ext_map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                $ext = $ext_map[$detected_mime];
                $new_filename = "story_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
                $target_path = $upload_dir . $new_filename;

                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target_path)) {
                    $stmt = $conn->prepare("INSERT INTO posts (user_id, category_id, title, content, image_path, alt_text) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("iissss", $user_id, $category_id, $title, $content, $target_path, $alt_text);

                    if ($stmt->execute()) {
                        $success = "Your story has been published! <a href='my_dashboard.php'>Go to My Dashboard</a>";
                    } else {
                        $error = "Database error while saving your story.";
                    }
                    $stmt->close();
                } else {
                    $error = "Server failed to save the uploaded image.";
                }
            }
        } else {
            $error = "Please select a valid cover image to upload.";
        }
    }
}
?>

<?php include 'header.php'; ?>

<main id="main-content" class="container">
    <h1>Publish a New Story</h1>
    <p>Share your daily campus experience, study routine, or budget tips.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success" role="status"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="create_post.php" method="POST" enctype="multipart/form-data" class="form-card">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

        <div class="form-group">
            <label for="title">Story Title *</label>
            <input type="text" id="title" name="title" required maxlength="150" placeholder="e.g., A Productive Friday at Tunku Tun Aminah Library">
        </div>

        <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Choose a Category --</option>
                <?php while ($cat = $cat_result->fetch_assoc()): ?>
                    <option value="<?php echo $cat['category_id']; ?>">
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="cover_image">Cover Image (JPG, PNG, WEBP — Max 1.5MB) *</label>
            <input type="file" id="cover_image" name="cover_image" accept=".jpg,.jpeg,.png,.webp" required>
        </div>

        <div class="form-group">
            <label for="alt_text">Image Alt Text (Accessibility Description for Screen Readers - WCAG) *</label>
            <input type="text" id="alt_text" name="alt_text" required maxlength="200" placeholder="e.g., Study notes and laptop on a wooden table near a library window">
        </div>

        <div class="form-group">
            <label for="content">Story Content *</label>
            <textarea id="content" name="content" rows="8" required placeholder="Write the details of your day here..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Publish Story</button>
        <a href="my_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</main>

<?php include 'footer.php'; ?>