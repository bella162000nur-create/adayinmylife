<?php
session_start();
require_once 'db.php';

$topics = ['Campus Survival Tips', 'OKU Accessibility Feedback', 'Information Access Suggestions'];
$statuses = ['Pending', 'Reviewed', 'Resolved'];
$error = '';
$success = $_SESSION['voices_success'] ?? '';
unset($_SESSION['voices_success']);
$topic_type = '';
$message = '';

function voices_escape($value) 
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) 
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// visitor can submit without sign in 
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $token = $_POST['csrf_token'] ?? '';
    $topic_type = is_string($_POST['topic_type'] ?? null) ? $_POST['topic_type'] : '';
    $message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) 
    {
        $error = 'Invalid security token. Please refresh and try again.';
    } 
    
    elseif (!in_array($topic_type, $topics, true)) 
    
    {
        $error = 'Please select a valid topic.';
    } 
    elseif ($message === '' || mb_strlen($message, 'UTF-8') > 1000) 
    
    {
        $error = 'Please enter a message between 1 and 1000 characters.';
    } 
    else 
        
    {
        $user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
        try 
        {
            $stmt = $conn->prepare("INSERT INTO student_voices (user_id, topic_type, message, status) VALUES (?, ?, ?, 'Pending')");
            $stmt->bind_param('iss', $user_id, $topic_type, $message);
            if (!$stmt->execute()) {
                throw new RuntimeException('Insert failed');
            }
            $voice_id = $conn->insert_id;
            $stmt->close();
            $_SESSION['voices_success'] = 'Your feedback has been submitted. Reference: SV-' . $voice_id . '. Status: Pending.';
            header('Location: student_voices.php#submission-result');
            exit();
        } 
        catch (Exception $e) 
        {
            error_log('Student Voices insert: ' . $e->getMessage());
            $error = 'Unable to submit feedback. Please try again later.';
        }
    }
}

// this filter public submission by topic/status/reference number.
$filter_topic = $_GET['topic'] ?? '';
$filter_status = $_GET['status'] ?? '';
$reference = $_GET['reference'] ?? '';
$filter_topic = in_array($filter_topic, $topics, true) ? $filter_topic : '';
$filter_status = in_array($filter_status, $statuses, true) ? $filter_status : '';
$reference = is_string($reference) ? trim($reference) : '';
$reference_id = 0;
$filter_error = '';
if ($reference !== '') 
{
    if (preg_match('/^(?:SV-)?([1-9][0-9]{0,9})$/i', $reference, $matches) && (float)$matches[1] <= 2147483647) 
    {
        $reference_id = (int)$matches[1];
    } 
    else 
    {
        $filter_error = 'Enter a valid reference, for example SV-1.';
    }
}

$voices = [];
$read_error = '';

try 
{
    $stmt = $conn->prepare("SELECT voice_id, topic_type, message, status, created_at FROM student_voices
        WHERE (? = '' OR topic_type = ?) AND (? = '' OR status = ?) AND (? = 0 OR voice_id = ?)
        ORDER BY created_at DESC, voice_id DESC LIMIT 50");
    $stmt->bind_param('ssssii', $filter_topic, $filter_topic, $filter_status, $filter_status, $reference_id, $reference_id);
    
    if (!$stmt->execute()) 
        { throw new RuntimeException('Read failed'); }

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) 
        { $voices[] = $row; }

    $stmt->close();
} 

catch (Exception $e) 
{
    error_log('Student Voices read: ' . $e->getMessage());
    $read_error = 'Feedback is temporarily unavailable.';
}

?>
<?php include 'header.php'; ?>
<main id="main-content" class="container">
    <section style="margin-bottom: 1.5rem;">
        <h1>Student Voices</h1>
        <p>Share campus survival tips, OKU accessibility feedback and suggestions to improve access to information.</p>
        <p><strong>SDG 9 (Target 9.c):</strong> Help make campus information and services more accessible to everyone.</p>
    </section>

    <section aria-labelledby="submit-heading" style="margin-bottom: 2rem;">
        <h2 id="submit-heading">Share Your Voice</h2>
        <p>Everyone can contribute, even without an account. Submissions are public. Do not include names, contact details or other private information.</p>
        <div id="submission-result">
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><?php echo voices_escape($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success" role="status"><?php echo voices_escape($success); ?></div>
            <?php endif; ?>
        </div>
        <form action="student_voices.php" method="POST" class="form-card">
            <input type="hidden" name="csrf_token" value="<?php echo voices_escape($_SESSION['csrf_token']); ?>">
            <div class="form-group">
                <label for="topic_type">Feedback Topic *</label>
                <select id="topic_type" name="topic_type" required>
                    <option value="">-- Choose a Topic --</option>
                    <?php foreach ($topics as $topic): ?>
                        <option value="<?php echo voices_escape($topic); ?>" <?php echo $topic_type === $topic ? 'selected' : ''; ?>><?php echo voices_escape($topic); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="message">Your Feedback or Suggestion *</label>
                <textarea id="message" name="message" rows="5" maxlength="1000" required aria-describedby="message-help" placeholder="Describe your tip, accessibility concern or suggestion..."><?php echo voices_escape($message); ?></textarea>
                <p id="message-help">Maximum 1000 characters. Keep your message respectful and relevant.</p>
            </div>
            <button type="submit" class="btn btn-primary">Submit Feedback</button>
        </form>
    </section>

    <section aria-labelledby="board-heading">
        <h2 id="board-heading">Community Feedback &amp; Status Tracking</h2>
        <p>Use your reference number or filter the community board to check the latest status.</p>
        <div class="form-card" style="margin-bottom: 1rem;">
            <p><strong>Pending:</strong> Waiting for admin review.</p>
            <p><strong>Reviewed:</strong> The admin has reviewed the feedback.</p>
            <p><strong>Resolved:</strong> The admin has marked the feedback as resolved.</p>
        </div>
        <form action="student_voices.php#board-heading" method="GET" class="form-card" style="margin-bottom: 1.5rem;">
            <div class="form-group">
                <label for="filter-topic">Filter by Topic</label>
                <select id="filter-topic" name="topic">
                    <option value="">All Topics</option>
                    <?php foreach ($topics as $topic): ?>
                        <option value="<?php echo voices_escape($topic); ?>" <?php echo $filter_topic === $topic ? 'selected' : ''; ?>><?php echo voices_escape($topic); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="filter-status">Filter by Status</label>
                <select id="filter-status" name="status">
                    <option value="">All Statuses</option>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?php echo voices_escape($status); ?>" <?php echo $filter_status === $status ? 'selected' : ''; ?>><?php echo voices_escape($status); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="reference">Reference Number (Optional)</label>
                <input type="text" id="reference" name="reference" maxlength="13" placeholder="e.g., SV-1" value="<?php echo voices_escape($reference); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Apply Filters</button>
            <a href="student_voices.php#board-heading" class="btn btn-secondary">Reset</a>
        </form>
        <?php if ($filter_error || $read_error): ?>
            <div class="alert alert-danger" role="alert"><?php echo voices_escape($filter_error ?: $read_error); ?></div>
        <?php elseif (!$voices): ?>
            <div class="form-card"><p>No feedback found. Try changing the filters or share your own feedback.</p></div>
        <?php else: ?>
            <p>Showing <?php echo count($voices); ?> submission(s), up to the latest 50.</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 1rem;">
                <?php foreach ($voices as $voice): ?>
                    <article class="form-card" style="min-width: 0; overflow-wrap: anywhere;">
                        <p><strong>SV-<?php echo (int)$voice['voice_id']; ?></strong></p>
                        <h3><?php echo voices_escape($voice['topic_type']); ?></h3>
                        <p><strong>Status:</strong> <?php echo voices_escape($voice['status']); ?></p>
                        <p><?php echo nl2br(voices_escape($voice['message'])); ?></p>
                        <p><time datetime="<?php echo date('Y-m-d\TH:i:s', strtotime($voice['created_at'])); ?>"><?php echo date('d M Y, h:i A', strtotime($voice['created_at'])); ?></time></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include 'footer.php'; ?>
