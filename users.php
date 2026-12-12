<?php
// users.php - Mini User Directory
$ch = curl_init('https://jsonplaceholder.typicode.com/users');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$body   = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status === 0) {
    die("Could not reach the server (status 0). Check your internet connection.");
}
if ($status !== 200) {
    die("Could not load users (status $status).");
}

$users = json_decode($body, true);
if (!$users || !is_array($users)) {
    die("Could not load users (invalid response).");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users Directory</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #333; padding: 8px 12px; text-align: left; }
        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        a { color: #2980b9; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .top-links { margin-bottom: 15px; }
        .count { font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>User Directory</h1>
    <div class="top-links">
        <a href="newpost.php">Create New Post</a>
    </div>
    <p class="count"><?= count($users) ?> users</p>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>City</th>
            <th>Company</th>
        </tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td>
                <a href="posts.php?userId=<?= (int)$u['id'] ?>">
                    <?= htmlspecialchars($u['name']) ?>
                </a>
            </td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['address']['city']) ?></td>
            <td><?= htmlspecialchars($u['company']['name']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
