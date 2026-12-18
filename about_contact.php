<?php
// about_contact.php
include 'header.php';

$feedback_status = '';
$name = $email = $subject = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    // Input sanitisation & validation
    $name = trim(htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'));
    $email = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
    $subject = trim(htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8'));
    $message = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));

    if (empty($name) || empty($email) || empty($message)) {
        $feedback_status = '<div role="alert" style="padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 4px; margin-bottom: 1rem;">Please fill in all required fields.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $feedback_status = '<div role="alert" style="padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 4px; margin-bottom: 1rem;">Please enter a valid email address.</div>';
    } else {
        // Optional: Insert into database `feedback` table if your group includes it
        // $stmt = $conn->prepare("INSERT INTO feedback (name, email, subject, message) VALUES (?, ?, ?, ?)");
        // $stmt->bind_param("ssss", $name, $email, $subject, $message);
        // $stmt->execute();

        $feedback_status = '<div role="status" style="padding: 1rem; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 1rem;">Thank you, ' . $name . '! Your feedback has been received.</div>';
        $name = $email = $subject = $message = '';
    }
}
?>

<main id="main-content" class="container" style="padding: 2rem 1rem;">
    <!-- Project Background -->
    <section aria-labelledby="about-heading">
        <h1 id="about-heading">About Us &amp; Our Mission</h1>
        <p><strong>A Day in My Life</strong> is a student-run lifestyle blog developed for BIC21203 (Web Development) at Universiti Tun Hussein Onn Malaysia (UTHM). Aligned with <strong>SDG 9 (Target 9.c)</strong>, our platform aims to provide inclusive, accessible, and lightweight digital access to everyday campus guides, survival tips, and community voices.</p>
    </section>

    <!-- 7-Member Team Profile -->
    <section aria-labelledby="team-heading" style="margin-top: 2rem;">
        <h2 id="team-heading">Meet Our 7-Member Team</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-top: 1rem;">
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 8px; background: #fff;"><strong>Member 1</strong><br>Project Lead &amp; Home UI</div>
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 8px; background: #fff;"><strong>Member 2</strong><br>Database &amp; Auth Developer</div>
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 8px; background: #fff;"><strong>Member 3</strong><br>Explore &amp; Search Developer</div>
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 8px; background: #fff;"><strong>Member 4</strong><br>SDG 9 Hub &amp; UML Designer</div>
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 8px; background: #fff;"><strong>Member 5</strong><br>Author CRUD &amp; ERD Designer</div>
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 8px; background: #fff;"><strong>Member 6</strong><br>Admin Panel &amp; Security</div>
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 8px; background: #fff;"><strong>Member 7</strong><br>Gallery, About, Accessibility &amp; QA</div>
        </div>
    </section>

    <!-- WCAG Accessibility Guide -->
    <section aria-labelledby="wcag-heading" style="margin-top: 2rem; padding: 1.5rem; background: #f4f6f8; border-left: 4px solid #0056b3; border-radius: 4px;">
        <h2 id="wcag-heading">WCAG Accessibility Guide</h2>
        <ul>
            <li><strong>Keyboard Navigation:</strong> Press <code>Tab</code> to move through links and forms, and <code>Enter</code> to activate.</li>
            <li><strong>Font &amp; Contrast Controls:</strong> Use the SDG 9 accessibility toggle on the navigation/home bar to enlarge text or switch to high-contrast mode.</li>
            <li><strong>Alt Text &amp; Captions:</strong> All images include descriptive <code>alt</code> attributes, and multimedia clips include captions or transcripts.</li>
            <li><strong>Low-Bandwidth Friendly:</strong> Images are compressed and lazy-loaded so the site stays fast on slow rural internet connections.</li>
        </ul>
    </section>

    <!-- Public Feedback Form -->
    <section aria-labelledby="contact-heading" style="margin-top: 2.5rem; max-width: 650px;">
        <h2 id="contact-heading">Contact &amp; Feedback Form</h2>
        <p>Have suggestions for our blog or noticed an accessibility issue? Let us know below.</p>
        
        <?php echo $feedback_status; ?>

        <form action="about_contact.php" method="POST" novalidate style="display: flex; flex-direction: column; gap: 1rem;">
            <div>
                <label for="name" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Full Name *</label>
                <input type="text" id="name" name="name" value="<?php echo $name; ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div>
                <label for="email" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Email Address *</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>" required style="width: 100%; padding: 0.6rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>

            <div>
                <label for="subject" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Topic / Subject</label>
                <select id="subject" name="subject" style="width: 100%; padding: 0.6rem; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="General Feedback">General Feedback</option>
                    <option value="Accessibility Issue (OKU)">Accessibility Issue (OKU)</option>
                    <option value="Blog Topic Suggestion">Blog Topic Suggestion</option>
                </select>
            </div>

            <div>
                <label for="message" style="display: block; font-weight: bold; margin-bottom: 0.25rem;">Message *</label>
                <textarea id="message" name="message" rows="5" required style="width: 100%; padding: 0.6rem; border: 1px solid #ccc; border-radius: 4px;"><?php echo $message; ?></textarea>
            </div>

            <button type="submit" name="submit_feedback" style="padding: 0.75rem 1.5rem; background: #0056b3; color: #fff; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; align-self: flex-start;">
                Send Feedback
            </button>
        </form>
    </section>
</main>

<?php include 'footer.php'; ?>