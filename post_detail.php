<?php
session_start();
require_once 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: explore.php");
    exit();
}
$post_id = (int) $_GET['id'];
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    if (!isset($_SESSION['user_id'])) {
        $msg = "Please log in to post a comment.";
    } else {
        $comment_text = trim($_POST['comment_text']);
        if (!empty($comment_text)) {
            $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment_text) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $post_id, $_SESSION['user_id'], $comment_text);
            if ($stmt->execute()) {
                $msg = "Comment posted successfully!";
            } else {
                $msg = "Failed to post comment.";
            }
            $stmt->close();
        } else {
            $msg = "Comment cannot be empty.";
        }
    }
}

// (posts + users + categories)
$sql_post = "SELECT p.post_id, p.title, p.content, p.cover_image, p.created_at,
                    u.username, c.category_name
             FROM posts p
             JOIN users u ON p.user_id = u.user_id
             JOIN categories c ON p.category_id = c.category_id
             WHERE p.post_id = ?";
$stmt = $conn->prepare($sql_post);
$stmt->bind_param("i", $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) {
    die("Article not found.");
}

// (comments + users)
$sql_comments = "SELECT cm.comment_text, cm.created_at, u.username
                 FROM comments cm
                 JOIN users u ON cm.user_id = u.user_id
                 WHERE cm.post_id = ?
                 ORDER BY cm.created_at DESC";
$stmt = $conn->prepare($sql_comments);
$stmt->bind_param("i", $post_id);
$stmt->execute();
$comments = $stmt->get_result();
$stmt->close();

include 'header.php';
?>

<main class="container" style="max-width: 850px; margin: 2rem auto; padding: 0 1rem;">
    <a href="explore.php">&larr; Back to Explore</a>

    <article>
        <p><strong>Category:</strong> <?= htmlspecialchars($post['category_name'], ENT_QUOTES, 'UTF-8') ?></p>
        <h1><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p><small>By <strong><?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></strong> | <?= htmlspecialchars($post['created_at']) ?></small></p>

        <?php if (!empty($post['cover_image'])): ?>
            <img src="<?= htmlspecialchars($post['cover_image'], ENT_QUOTES, 'UTF-8') ?>"
                 alt="<?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?>"
                 style="width:100%; max-height:420px; object-fit:cover; border-radius:8px; margin:1rem 0;">
        <?php endif; ?>

        <div class="post-content" style="line-height:1.7; margin-top:1rem;">
            <?= nl2br(htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8')) ?>
        </div>
    </article>

    <hr style="margin:2rem 0;">

    <section aria-labelledby="comments-heading">
        <h2 id="comments-heading">Comments (<?= $comments->num_rows ?>)</h2>

        <?php if (!empty($msg)): ?>
            <p role="alert" style="color: #0b5ed7; font-weight: bold;"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="POST" action="post_detail.php?id=<?= $post_id ?>" style="margin-bottom:1.5rem;">
                <label for="comment_text">Add a Comment:</label><br>
                <textarea id="comment_text" name="comment_text" rows="3" required
                          style="width:100%; padding:0.5rem; margin:0.5rem 0;"></textarea><br>
                <button type="submit" name="submit_comment">Post Comment</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Log in</a> to leave a comment.</p>
        <?php endif; ?>

        <?php if ($comments->num_rows > 0): ?>
            <?php while ($cm = $comments->fetch_assoc()): ?>
                <div style="border:1px solid #ddd; padding:0.8rem; border-radius:6px; margin-bottom:0.8rem;">
                    <strong><?= htmlspecialchars($cm['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <small style="color:#666;"> — <?= htmlspecialchars($cm['created_at']) ?></small>
                    <p style="margin:0.4rem 0 0;"><?= nl2br(htmlspecialchars($cm['comment_text'], ENT_QUOTES, 'UTF-8')) ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No comments yet. Be the first to share your thoughts!</p>
        <?php endif; ?>
    </section>
</main>

<?php include 'footer.php'; ?>