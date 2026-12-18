
<?php
session_start();
require_once 'db.php';

// Get featured posts
$featuredQuery = "
    SELECT posts.*, categories.category_name, users.full_name
    FROM posts
    JOIN categories ON posts.category_id = categories.category_id
    JOIN users ON posts.user_id = users.user_id
    ORDER BY posts.created_at DESC
    LIMIT 3
";

$featuredResult = $conn->query($featuredQuery);

// Get latest posts
$latestQuery = "
    SELECT posts.*, categories.category_name, users.full_name
    FROM posts
    JOIN categories ON posts.category_id = categories.category_id
    JOIN users ON posts.user_id = users.user_id
    ORDER BY posts.created_at DESC
    LIMIT 6
";

$latestResult = $conn->query($latestQuery);

// Get categories
$categoryResult = $conn->query("
    SELECT * FROM categories ORDER BY category_name ASC
");

require_once 'header.php';
?>

<main>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container hero-content">

            <div class="hero-text">
                <span class="hero-label">UTHM STUDENT COMMUNITY</span>

                <h1>Every Student Has a Story to Tell.</h1>

                <p>
                    A Day in My Life is a space where students share
                    their daily experiences, campus memories,
                    study journeys and little moments that matter.
                </p>

                <div class="hero-buttons">
                    <a href="explore.php" class="btn">
                        Explore Stories
                    </a>

                    <a href="register.php" class="btn btn-outline">
                        Share Your Story
                    </a>
                </div>
            </div>

            <div class="hero-image">
                <img src="library.png"
                     alt="A university library study environment">
            </div>

        </div>
    </section>


    <!-- INTRODUCTION -->
    <section class="intro-section container">

        <div class="section-heading">
            <span>WELCOME TO OUR COMMUNITY</span>
            <h2>More Than Just a Campus Life</h2>

            <p>
                From early morning lectures to late-night study sessions,
                discover the experiences that make every student's journey unique.
            </p>
        </div>

    </section>


    <!-- CATEGORIES -->
    <section class="category-section container">

        <div class="section-title">
            <div>
                <span>DISCOVER</span>
                <h2>Explore by Category</h2>
            </div>

            <a href="explore.php" class="text-link">
                View All Stories →
            </a>
        </div>

        <div class="category-grid">

            <?php if ($categoryResult && $categoryResult->num_rows > 0): ?>

                <?php while ($category = $categoryResult->fetch_assoc()): ?>

                    <a class="category-card"
                       href="explore.php?category=<?= urlencode($category['category_id']) ?>">

                        <h3>
                            <?= htmlspecialchars($category['category_name']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($category['description'] ?? '') ?>
                        </p>

                        <span>Explore Stories →</span>

                    </a>

                <?php endwhile; ?>

            <?php endif; ?>

        </div>

    </section>


    <!-- FEATURED STORIES -->
    <section class="featured-section">

        <div class="container">

            <div class="section-title">
                <div>
                    <span>HANDPICKED EXPERIENCES</span>
                    <h2>Featured Stories</h2>
                </div>
            </div>

            <div class="story-grid">

                <?php if ($featuredResult && $featuredResult->num_rows > 0): ?>

                    <?php while ($post = $featuredResult->fetch_assoc()): ?>

                        <article class="story-card">

                            <img
                                src="<?= htmlspecialchars($post['image_path']) ?>"
                                alt="<?= htmlspecialchars($post['alt_text']) ?>"
                            >

                            <div class="story-info">

                                <span class="story-category">
                                    <?= htmlspecialchars($post['category_name']) ?>
                                </span>

                                <h3>
                                    <?= htmlspecialchars($post['title']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars(substr(strip_tags($post['content']), 0, 130)) ?>...
                                </p>

                                <small>
                                    By <?= htmlspecialchars($post['full_name']) ?>
                                </small>

                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p class="empty-message">
                        No stories have been published yet.
                        Be the first to share your experience!
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!-- LATEST STORIES -->
    <section class="latest-section container">

        <div class="section-title">
            <div>
                <span>RECENT UPDATES</span>
                <h2>Latest Stories</h2>
            </div>

            <a href="explore.php" class="text-link">
                Explore More →
            </a>
        </div>

        <div class="latest-grid">

            <?php if ($latestResult && $latestResult->num_rows > 0): ?>

                <?php while ($post = $latestResult->fetch_assoc()): ?>

                    <article class="latest-card">

                        <img
                            src="<?= htmlspecialchars($post['image_path']) ?>"
                            alt="<?= htmlspecialchars($post['alt_text']) ?>"
                        >

                        <div class="latest-info">

                            <span>
                                <?= htmlspecialchars($post['category_name']) ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($post['title']) ?>
                            </h3>

                            <small>
                                By <?= htmlspecialchars($post['full_name']) ?>
                            </small>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No latest stories available yet.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- SDG 9 SECTION -->
    <section class="sdg-section">

        <div class="container sdg-content">

            <div>
                <span>OUR INITIATIVE</span>

                <h2>Technology for a More Inclusive Student Community</h2>

                <p>
                    Supporting Sustainable Development Goal 9 through
                    innovation, accessibility and digital sharing.
                    Every student deserves a platform to express their voice.
                </p>

                <a href="student_voices.php" class="btn">
                    Student Voices (SDG 9)
                </a>
            </div>

            <div class="sdg-number">
                <strong>9</strong>
                <span>INDUSTRY, INNOVATION AND INFRASTRUCTURE</span>
            </div>

        </div>

    </section>


    <!-- CALL TO ACTION -->
    <section class="cta-section container">

        <h2>Your Story Matters.</h2>

        <p>
            Share your campus experiences and inspire other students.
        </p>

        <a href="register.php" class="btn">
            Join Our Community
        </a>

    </section>

</main>

<?php require_once 'footer.php'; ?>
