<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);
$msg = "";
$msg_type = "info";

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $check_stmt = $conn->prepare("SELECT image_path FROM posts WHERE post_id = ? AND user_id = ?");
    $check_stmt->bind_param("ii", $delete_id, $user_id);
    $check_stmt->execute();
    $res = $check_stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (!empty($row['image_path']) && file_exists($row['image_path'])) {
            unlink($row['image_path']);
        }

        $del_stmt = $conn->prepare("DELETE FROM posts WHERE post_id = ? AND user_id = ?");
        $del_stmt->bind_param("ii", $delete_id, $user_id);
        if ($del_stmt->execute()) {
            $msg = "Story deleted successfully.";
            $msg_type = "success";
        } else {
            $msg = "Failed to delete story.";
            $msg_type = "danger";
        }
        $del_stmt->close();
    } else {
        $msg = "Unauthorized action or story not found.";
        $msg_type = "danger";
    }
    $check_stmt->close();
}

$sql = "SELECT p.post_id, p.title, p.image_path, p.alt_text, p.created_at, c.category_name 
        FROM posts p 
        INNER JOIN categories c ON p.category_id = c.category_id 
        WHERE p.user_id = ? 
        ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include 'header.php'; ?>

<main id="main-content" class="container">
    <div class="dashboard-header">
        <div>
            <h1>My Stories Dashboard</h1>
            <p>Manage, update, or remove your published daily stories.</p>
        </div>
        <a href="create_post.php" class="btn btn-primary">+ Write New Story</a>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?php echo $msg_type; ?>" role="status"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Story Title</th>
                        <th>Category</th>
                        <th>Published Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($row['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($row['alt_text']); ?>" 
                                     style="width: 85px; height: 55px; object-fit: cover; border-radius: 4px;">
                            </td>
                            <td>
                                <a href="post_detail.php?id=<?php echo $row['post_id']; ?>">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
                            <td>
                                <a href="edit_post.php?id=<?php echo $row['post_id']; ?>" class="btn btn-edit">Edit</a>
                                <a href="my_dashboard.php?delete_id=<?php echo $row['post_id']; ?>" 
                                   class="btn btn-delete"
                                   onclick="return confirm('Are you sure you want to permanently delete this story?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="form-card">
            <p>You have not published any stories yet. Click <strong>+ Write New Story</strong> to create your first post.</p>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>