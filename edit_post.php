<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$post_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = "";
$success = "";

$stmt = $conn->prepare("SELECT * FROM posts WHERE post_id = ? AND user_id = ?");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) {
    die("Access Denied: Story not found or you do not have permission to edit it.");
}

$cat_result = $conn->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $category_id = intval($_POST['category_id']);
    $content = trim($_POST['content']);
    $alt_text = trim($_POST['alt_text']);
    $image_path = $post['image_path'];

    if (empty($title) || empty($content) || empty($alt_text) || $category_id <= 0) {
        $error = "All text fields including Alt Text are required.";
    } else {
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $detected_mime = finfo_file($finfo, $_FILES['cover_image']['tmp_name']);
            finfo_close($finfo);

            if (!in_array($detected_mime, $allowed_mimes)) {
                $error = "Invalid file format. Only JPG, PNG, and WEBP are allowed.";
            } elseif ($_FILES['cover_image']['size'] > 1572864) {
                $error = "Image size must be under 1.5MB.";
            } else {
                $ext_map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                $new_filename = "story_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext_map[$detected_mime];
                $target_path = "uploads/" . $new_filename;

                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target_path)) {
                    if (!empty($image_path) && file_exists($image_path)) {
                        unlink($image_path);
                    }
                    $image_path = $target_path;
                } else {
                    $error = "Failed to upload replacement image.";
                }
            }
        }

        if (empty($error)) {
            $upd_stmt = $conn->prepare("UPDATE posts SET category_id = ?, title = ?, content = ?, image_path = ?, alt_text = ? WHERE post_id = ? AND user_id = ?");
            $upd_stmt->bind_param("issssii", $category_id, $title, $content, $image_path, $alt_text, $post_id, $user_id);

            if ($upd_stmt->execute()) {
                $success = "Story updated successfully! <a href='my_dashboard.php'>Return to My Dashboard</a>";
                $post['title'] = $title;
                $post['category_id'] = $category_id;
                $post['content'] = $content;
                $post['image_path'] = $image_path;
                $post['alt_text'] = $alt_text;
            } else {
                $error = "Database error while updating story.";
            }
            $upd_stmt->close();
        }
    }
}
?>

<?php include 'header.php'; ?>

<main id="main-content" class="container">
    <h1>Edit Story</h1>

    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success" role="status"><?php echo $success; ?></div>
    <?php endif; ?>

    <form action="edit_post.php?id=<?php echo $post_id; ?>" method="POST" enctype="multipart/form-data" class="form-card">
        <div class="form-group">
            <label for="title">Story Title *</label>
            <input type="text" id="title" name="title" required maxlength="150" value="<?php echo htmlspecialchars($post['title']); ?>">
        </div>

        <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
                <?php while ($cat = $cat_result->fetch_assoc()): ?>
                    <option value="<?php echo $cat['category_id']; ?>" <?php if ($cat['category_id'] == $post['category_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <p><strong>Current Cover Image:</strong></p>
            <img src="<?php echo htmlspecialchars($post['image_path']); ?>" alt="<?php echo htmlspecialchars($post['alt_text']); ?>" style="max-width: 240px; border-radius: 6px; margin: 0.5rem 0;">
            <br>
            <label for="cover_image">Upload New Cover Image (Optional — Max 1.5MB)</label>
            <input type="file" id="cover_image" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <div class="form-group">
            <label for="alt_text">Image Alt Text (WCAG Accessibility) *</label>
            <input type="text" id="alt_text" name="alt_text" required maxlength="200" value="<?php echo htmlspecialchars($post['alt_text']); ?>">
        </div>

        <div class="form-group">
            <label for="content">Story Content *</label>
            <textarea id="content" name="content" rows="8" required><?php echo htmlspecialchars($post['content']); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="my_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</main>

<?php include 'footer.php'; ?>