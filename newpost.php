<?php
// newpost.php - Create a new post via POST
$message = '';
$responseJson = '';
$status = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = isset($_POST['title']) ? trim($_POST['title']) : '';
    $body   = isset($_POST['body'])  ? trim($_POST['body'])  : '';
    $userId = isset($_POST['userId']) ? (int)$_POST['userId'] : 0;

    if ($title === '' || $body === '' || $userId < 1 || $userId > 10) {
        $message = 'Please fill in Title, Body, and select a valid User (1-10).';
    } else {
        $payload = [
            'title'  => $title,
            'body'   => $body,
            'userId' => $userId
        ];

        $ch = curl_init('https://jsonplaceholder.typicode.com/posts');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json; charset=UTF-8'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $responseBody = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status === 0) {
            $message = 'Could not reach the server (status 0). Check your internet connection.';
        } elseif ($status === 201) {
            $message = '201 Created';
            $responseJson = $responseBody;
        } else {
            $message = "Request failed with status $status.";
            $responseJson = $responseBody;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Post</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; max-width: 600px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], textarea, select {
            width: 100%; padding: 8px; margin-top: 4px;
            box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;
        }
        textarea { height: 120px; resize: vertical; }
        button {
            margin-top: 18px; padding: 10px 20px;
            background: #27ae60; color: white; border: none;
            border-radius: 4px; cursor: pointer; font-size: 16px;
        }
        button:hover { background: #219150; }
        .msg { margin: 15px 0; padding: 12px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        pre {
            background: #f4f4f4; padding: 12px; border-radius: 4px;
            overflow-x: auto; white-space: pre-wrap;
        }
        a { color: #2980b9; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <p><a href="users.php">&larr; Back to Users</a></p>
    <h1>Create New Post</h1>

    <?php if ($message): ?>
        <div class="msg <?= ($status === 201) ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php if ($responseJson): ?>
            <h3>API Response:</h3>
            <pre><?= htmlspecialchars($responseJson) ?></pre>
        <?php endif; ?>
    <?php endif; ?>

    <form method="post" action="newpost.php">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" required
               value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">

        <label for="body">Body</label>
        <textarea id="body" name="body" required><?= isset($_POST['body']) ? htmlspecialchars($_POST['body']) : '' ?></textarea>

        <label for="userId">User</label>
        <select id="userId" name="userId" required>
            <option value="">-- Select User --</option>
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <option value="<?= $i ?>"
                    <?= (isset($_POST['userId']) && (int)$_POST['userId'] === $i) ? 'selected' : '' ?>>
                    User <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <button type="submit">Create Post</button>
    </form>
</body>
</html>
