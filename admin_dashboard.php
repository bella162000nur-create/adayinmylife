<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";

// DELETE POST
if (isset($_GET['delete_post']) && is_numeric($_GET['delete_post'])) {
    $id = (int) $_GET['delete_post'];
    $stmt = $conn->prepare("DELETE FROM posts WHERE post_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $msg = "Post #$id deleted.";
}

// DELETE COMMENT
if (isset($_GET['delete_comment']) && is_numeric($_GET['delete_comment'])) {
    $id = (int) $_GET['delete_comment'];
    $stmt = $conn->prepare("DELETE FROM comments WHERE comment_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $msg = "Comment #$id deleted.";
}

// UPDATE STATUS STUDENT VOICES (SDG 9)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_voice'])) {
    $voice_id = (int) $_POST['voice_id'];
    $new_status = $_POST['status'];
    $allowed = ['Pending', 'Reviewed', 'Resolved'];

    if (in_array($new_status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE student_voices SET status = ? WHERE voice_id = ?");
        $stmt->bind_param("si", $new_status, $voice_id);
        $stmt->execute();
        $stmt->close();
        $msg = "Student Voice #$voice_id updated to $new_status.";
    }
}

$posts = $conn->query("SELECT p.post_id, p.title, u.username, c.category_name AS category, p.created_at
                       FROM posts p
                       JOIN users u ON p.user_id = u.user_id
                       JOIN categories c ON p.category_id = c.category_id
                       ORDER BY p.created_at DESC");

$voices = $conn->query("SELECT voice_id, topic_type, message, status, created_at
                        FROM student_voices
                        ORDER BY created_at DESC");

$users = $conn->query("SELECT user_id, username, email, role, created_at FROM users ORDER BY created_at DESC");

$comments = $conn->query("SELECT cm.comment_id, cm.comment_text, u.username, p.title
                          FROM comments cm
                          JOIN users u ON cm.user_id = u.user_id
                          JOIN posts p ON cm.post_id = p.post_id
                          ORDER BY cm.created_at DESC");

include 'header.php';
?>

<main class="container" style="max-width: 1100px; margin: 2rem auto; padding: 0 1rem;">
    <h1>Admin Dashboard</h1>
    <?php if (!empty($msg)): ?>
        <p role="status" style="padding:0.6rem; background:#d1e7dd; color:#0f5132; border-radius:5px;">
            <?= htmlspecialchars($msg) ?>
        </p>
    <?php endif; ?>

    <section style="margin-top:2rem;">
        <h2>Student Voices / SDG 9 Feedback</h2>
        <div style="overflow-x:auto;">
            <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr><th>ID</th><th>Topic</th><th>Title</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($v = $voices->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$v['voice_id'] ?></td>
                            <td><?= htmlspecialchars($v['topic_type']) ?></td>
                            <td><?= htmlspecialchars($v['title']) ?></td>
                            <td><strong><?= htmlspecialchars($v['status']) ?></strong></td>
                            <td>
                                <form method="POST" style="display:flex; gap:0.4rem;">
                                    <input type="hidden" name="voice_id" value="<?= (int)$v['voice_id'] ?>">
                                    <select name="status">
                                        <?php foreach (['Pending', 'Reviewed', 'Resolved'] as $st): ?>
                                            <option value="<?= $st ?>" <?= $v['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="update_voice">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section style="margin-top:2rem;">
        <h2>Manage Posts</h2>
        <div style="overflow-x:auto;">
            <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($p = $posts->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$p['post_id'] ?></td>
                            <td><a href="post_detail.php?id=<?= (int)$p['post_id'] ?>"><?= htmlspecialchars($p['title']) ?></a></td>
                            <td><?= htmlspecialchars($p['username']) ?></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td>
                                <a href="admin_dashboard.php?delete_post=<?= (int)$p['post_id'] ?>"
                                   onclick="return confirm('Delete this post?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section style="margin-top:2rem;">
        <h2>Manage Comments</h2>
        <div style="overflow-x:auto;">
            <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr><th>ID</th><th>User</th><th>Post</th><th>Comment</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($c = $comments->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$c['comment_id'] ?></td>
                            <td><?= htmlspecialchars($c['username']) ?></td>
                            <td><?= htmlspecialchars($c['title']) ?></td>
                            <td><?= htmlspecialchars($c['comment_text']) ?></td>
                            <td>
                                <a href="admin_dashboard.php?delete_comment=<?= (int)$c['comment_id'] ?>"
                                   onclick="return confirm('Delete this comment?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section style="margin-top:2rem;">
        <h2>Registered Users</h2>
        <div style="overflow-x:auto;">
            <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Joined</th></tr>
                </thead>
                <tbody>
                    <?php while ($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$u['user_id'] ?></td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= htmlspecialchars($u['role']) ?></td>
                            <td><?= htmlspecialchars($u['created_at']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>