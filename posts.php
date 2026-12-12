<?php
// posts.php - Posts for a specific user
$userId = isset($_GET['userId']) ? (int)$_GET['userId'] : 0;

if ($userId <= 0) {
    echo '<!DOCTYPE html><html><head><title>No user selected</title></head><body>';
    echo '<h1>No user selected</h1>';
    echo '<p><a href="users.php">Back to Users</a></p>';
    echo '</body></html>';
    exit;
}

// Optional bonus: fetch user name
$userName = null;
$chUser = curl_init("https://jsonplaceholder.typicode.com/users/$userId");
curl_setopt($chUser, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chUser, CURLOPT_TIMEOUT, 10);
$userBody = curl_exec($chUser);
$userStatus = curl_getinfo($chUser, CURLINFO_HTTP_CODE);
curl_close($chUser);

if ($userStatus === 200) {
    $userData = json_decode($userBody, true);
    if ($userData && isset($userData['name'])) {
        $userName = $userData['name'];
    }
}

// Fetch posts
$ch = curl_init("https://jsonplaceholder.typicode.com/posts?userId=$userId");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$body   = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status === 0) {
    die("Could not reach the server (status 0). Check your internet connection.");
}
if ($status !== 200) {
    die("Could not load posts (status $status).");
}

$posts = json_decode($body, true);
if (!is_array($posts)) {
    die("Could not load posts (invalid response).");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posts<?= $userName ? ' by ' . htmlspecialchars($userName) : '' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; max-width: 800px; }
        h1 { color: #2c3e50; }
        h2 { color: #34495e; margin-top: 25px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .post-body { margin: 8px 0 20px; line-height: 1.5; color: #333; }
        a { color: #2980b9; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .empty { color: #c0392b; font-style: italic; }
    </style>
</head>
<body>
    <p><a href="users.php">&larr; Back to Users</a></p>

    <?php if ($userName): ?>
        <h1>Posts by <?= htmlspecialchars($userName) ?></h1>
    <?php else: ?>
        <h1>Posts for User #<?= $userId ?></h1>
    <?php endif; ?>

    <?php if (empty($posts)): ?>
        <p class="empty">This user has no posts.</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <h2><?= htmlspecialchars($post['title']) ?></h2>
            <div class="post-body"><?= htmlspecialchars($post['body']) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
