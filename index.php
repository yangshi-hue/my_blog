<?php
// Include database configuration
require_once 'config.php';

// Set page title
$pageTitle = 'My Blog - Home';

// Include header
include 'includes/header.php';
?>

<?php
try {
    // Fetch all users
    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
    
    // Fetch all posts with author information
    $sql = "SELECT posts.*, users.name as author_name, users.email as author_email
            FROM posts 
            INNER JOIN users ON posts.user_id = users.id 
            ORDER BY posts.created_at DESC";
    $stmt = $pdo->query($sql);
    $posts = $stmt->fetchAll();
    
    // Get statistics
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $postCount = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    
} catch(PDOException $e) {
    echo "<div class='error-message'>";
    echo "<strong>Database Error:</strong> " . $e->getMessage();
    echo "</div>";
    include 'includes/footer.php';
    exit;
}
?>

<!-- Statistics Section -->
<h2 class="section-title">📊 Statistics</h2>
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-number"><?php echo $userCount; ?></div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $postCount; ?></div>
        <div class="stat-label">Total Posts</div>
    </div>
</div>

<!-- Users Section -->
<h2 class="section-title">👥 All Users</h2>
<?php foreach ($users as $user): ?>
    <div class="user-card">
        <strong><?php echo htmlspecialchars($user['name']); ?></strong>
        <div class="user-email">📧 <?php echo htmlspecialchars($user['email']); ?></div>
        <div class="user-date">⏰ Joined: <?php echo $user['created_at']; ?></div>
    </div>
<?php endforeach; ?>

<!-- Posts Section -->
<h2 class="section-title">📝 All Blog Posts</h2>
<?php foreach ($posts as $post): ?>
    <div class="post-card">
        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
        <p><?php echo htmlspecialchars($post['content']); ?></p>
        <div class="post-meta">
            <div class="author">
                ✍️ Written by: <strong><?php echo htmlspecialchars($post['author_name']); ?></strong>
                (<?php echo htmlspecialchars($post['author_email']); ?>)
            </div>
            <div class="date">
                📅 Posted on: <?php echo $post['created_at']; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php
// Include footer
include 'includes/footer.php';
?>