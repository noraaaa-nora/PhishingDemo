<?php
// 1. Establish the hardcoded administrative access rules
$admin_user = "admin";
$admin_pass = "pass1234";

// 2. Check if the login form was submitted
$authenticated = false;
$error = "";

if (isset($_POST['username']) && isset($_POST['password'])) {
    if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
        $authenticated = true;
    } else {
        $error = "Invalid administrator credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VAPT Administrative Console</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #1a1a1a; color: #fff; padding: 40px; }
        .box { max-width: 800px; margin: 0 auto; background: #2a2a2a; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
        h2 { color: #00ff66; border-bottom: 2px solid #333; padding-bottom: 10px; }
        input[type="text"], input[type="password"] { width: 95%; padding: 12px; margin: 10px 0; border: 1px solid #444; background: #111; color: #fff; border-radius: 4px; }
        button { background: #00ff66; color: #000; font-weight: bold; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; }
        pre { background: #111; padding: 20px; border-left: 4px solid #00ff66; overflow-x: auto; color: #00ff66; font-family: monospace; }
        .error { color: #ff3333; font-weight: bold; }
    </style>
</head>
<body>

<div class="box">
    <?php if (!$authenticated): ?>
        <!-- LOGIN SCREEN FOR THE ADMIN PANEL -->
        <h2>VAPT Administrator Authentication Node</h2>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>Admin Username:</label>
            <input type="text" name="username" required autocomplete="off">
            <label>Password:</label>
            <input type="password" name="password" required>
            <button type="submit">Access Database</button>
        </form>
    <?php else: ?>
        <!-- WHAT YOU SEE AFTER YOU LOG IN WITH ADMIN / PASS1234 -->
        <h2>Live Intercept Database Logs</h2>
        <p>Authorized Session Active. Showing data entries from <code>creds.txt</code>:</p>
        
        <pre><?php 
            if (file_exists("creds.txt") && filesize("creds.txt") > 0) {
                echo htmlspecialchars(file_get_contents("creds.txt"));
            } else {
                echo "No credentials captured yet. Awaiting target interaction...";
            }
        ?></pre>
        
        <br>
        <button onclick="window.location.reload();">Refresh Logs</button>
    <?php endif; ?>
</div>

</body>
</html>
