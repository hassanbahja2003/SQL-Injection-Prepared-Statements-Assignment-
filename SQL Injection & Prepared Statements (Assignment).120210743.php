<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'testdb');     
define('DB_USER', 'root');       
define('DB_PASS', '');           
define('DB_CHARSET', 'utf8mb4');


$pdo = null;
$db_error = null;

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
  
    $db_error = "Database connection failed. Check your settings.";
}


$searched = false;
$input_username = '';
$rows = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $searched = true;
    $input_username = trim((string)($_POST['username'] ?? ''));

    if ($db_error) {
        $message = $db_error;
    } elseif ($input_username === '') {
        $message = "Please enter a username.";
    } else {
        try {
           
            $stmt = $pdo->prepare("SELECT id, username FROM users WHERE username = ?");
            $stmt->execute([$input_username]);
            $rows = $stmt->fetchAll();

            if (!$rows) {
                $message = "No results found.";
            }
        } catch (PDOException $e) {
            $message = "Query error occurred.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Secure User Search (PDO Prepared Statements)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .box { max-width: 600px; padding: 16px; border: 1px solid #ddd; border-radius: 10px; }
        label { display:block; margin-bottom: 8px; font-weight: 600; }
        input[type="text"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px; }
        button { margin-top: 12px; padding: 10px 14px; border: 0; border-radius: 8px; cursor: pointer; }
        .msg { margin-top: 16px; padding: 10px; border-radius: 8px; background: #f6f6f6; }
        table { width: 100%; margin-top: 12px; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #fafafa; }
        .hint { font-size: 13px; color: #555; margin-top: 10px; }
        code { background: #f2f2f2; padding: 2px 6px; border-radius: 6px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Search User</h2>

  
    <form method="POST" autocomplete="off">
        <label for="username">Enter username:</label>
        <input id="username" type="text" name="username" required
               value="<?php echo htmlspecialchars($input_username, ENT_QUOTES, 'UTF-8'); ?>" />
        <button type="submit" name="search">Search</button>
    </form>

    <div class="hint">
        Try a normal search (e.g. <code>ahmad</code>)<br>
        Try an injection attempt (will fail): <code>' OR 1=1 --</code>
    </div>

  
    <?php if ($searched): ?>
        <?php if ($message): ?>
            <div class="msg"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if (!empty($rows)): ?>
            <h3>Result</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?php echo htmlspecialchars((string)$r['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars((string)$r['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>

</div>

</body>
</html>
