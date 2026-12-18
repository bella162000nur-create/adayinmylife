<?php
session_start();
require_once 'db.php';

// 1. Get selected category ID and search keyword from URL parameters
$selected_cat = isset($_GET['category']) ? intval($_GET['category']) : 0;
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

// 2. Fetch all categories and count total stories per category
$cat_sql = "SELECT c.category_id, c.category_name, COUNT(p.post_id) AS total_posts
            FROM categories c
            LEFT JOIN posts p ON c.category_id = p.category_id
            GROUP BY c.category_id, c.category_name
            ORDER BY c.category_name ASC";
$cat_result = $conn->query($cat_sql);

// Count total published stories across all categories
$total_all_res = $conn->query("SELECT COUNT(*) AS total FROM posts");
$total_all = $total_all_res ? $total_all_res->fetch_assoc()['total'] : 0;

// 3. Build dynamic SQL query with prepared statements to prevent SQL injection
$sql = "SELECT p.post_id, p.title, p.content, p.image_path, p.alt_text, p.created_at, c.category_name
        FROM posts p
        INNER JOIN categories c ON p.category_id = c.category_id
        WHERE 1=1";

$params = [];
$types = "";

if ($selected_cat > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $selected_cat;
    $types .= "i";
}

if (!empty($keyword)) {
    $sql .= " AND (p.title LIKE ? OR p.content LIKE ?)";
    $like_keyword = "%" . $keyword . "%";
    $params[] = $like_keyword;
    $params[] = $like_keyword;
    $types .= "ss";
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$posts_result = $stmt->get_result();
?>

<?php include 'header.php'; ?>

<main id="main-content" class="container">
    <section class="explore-header" style="margin-bottom: 1.5rem;">
        <h1>Explore Campus Guides &amp; Stories</h1>
        <p>Browse daily student routines, study tips, campus life, and budget guides.</p>
    </section>

    <!-- Search Bar with WCAG Accessibility Label -->
    <form action="explore.php" method="GET" role="search" class="form-card" style="margin-bottom: 1.5rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <?php if ($selected_cat > 0): ?>
            <input type="hidden" name="category" value="<?php echo $selected_cat; ?>">
        <?php endif; ?>
        
        <label for="search-input" class="sr-only" style="position:absolute; left:-9999px;">Search stories by keyword</label>
        <input type="text" id="search-input" name="search" 
               placeholder="Search stories by title or keyword..." 
               value="<?php echo htmlspecialchars($keyword); ?>"
               style="flex: 1; min-width: 220px; padding: 0.6rem;">
        
        <button type="submit" class="btn btn-primary">Search</button>
        <?php if (!empty($keyword) || $selected_cat > 0): ?>
            <a href="explore.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Category Filter Buttons -->
    <nav aria-label="Story Categories" style="margin-bottom: 1.5rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <a href="explore.php<?php echo !empty($keyword) ? '?search=' . urlencode($keyword) : ''; ?>" 
           class="btn <?php echo ($selected_cat === 0) ? 'btn-primary' : 'btn-secondary'; ?>">
            All Stories (<?php echo $total_all; ?>)
        </a>

        <?php if ($cat_result): ?>
            <?php while ($cat = $cat_result->fetch_assoc()): ?>
                <?php 
                    $cat_url = "explore.php?category=" . $cat['category_id'];
                    if (!empty($keyword)) {
                        $cat_url .= "&search=" . urlencode($keyword);
                    }
                    $is_active = ($selected_cat === intval($cat['category_id']));
                ?>
                <a href="<?php echo $cat_url; ?>" 
                   class="btn <?php echo $is_active ? 'btn-primary' : 'btn-secondary'; ?>">
                    <?php echo htmlspecialchars($cat['category_name']); ?> (<?php echo $cat['total_posts']; ?>)
                </a>
            <?php endwhile; ?>
        <?php endif; ?>
    </nav>

    <!-- Story Cards Grid -->
    <?php if ($posts_result->num_rows > 0): ?>
        <div class="stories-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
            <?php while ($row = $posts_result->fetch_assoc()): ?>
                <article class="story-card form-card" style="display: flex; flex-direction: column; justify-content: space-between; padding: 1rem;">
                    <div>
                        <img src="<?php echo htmlspecialchars($row['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($row['alt_text']); ?>" 
                             loading="lazy"
                             style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px; margin-bottom: 0.8rem;">
                        
                        <span class="badge" style="font-size: 0.8rem; font-weight: bold; color: #2c5e3b;">
                            <?php echo htmlspecialchars($row['category_name']); ?>
                        </span>
                        
                        <h2 style="font-size: 1.2rem; margin: 0.4rem 0;">
                            <a href="post_detail.php?id=<?php echo $row['post_id']; ?>">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </a>
                        </h2>
                        
                        <p style="font-size: 0.9rem; color: #444;">
                            <?php 
                                $excerpt = strip_tags($row['content']);
                                echo htmlspecialchars(mb_strimwidth($excerpt, 0, 110, "...")); 
                            ?>
                        </p>
                    </div>

                    <div style="margin-top: 1rem; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: #666;">
                        <time datetime="<?php echo date('Y-m-d', strtotime($row['created_at'])); ?>">
                            <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                        </time>
                        <a href="post_detail.php?id=<?php echo $row['post_id']; ?>" class="btn btn-primary" style="padding: 0.3rem 0.7rem; font-size: 0.85rem;">
                            Read More
                        </a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="form-card">
            <p>No stories found matching your search or category filter. Try resetting the filter or <a href="create_post.php">write a new story</a>!</p>
        </div>
    <?php endif; ?>
</main>

<?php 
$stmt->close();
include 'footer.php'; 
?>