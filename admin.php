<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Administration Portal</title>
    <style>
        body { background: #0d1117; color: #c9d1d9; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #161b22; padding: 2rem; border-radius: 6px; border: 1px solid #30363d; width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.5); }
        h2 { text-align: center; margin-bottom: 1.5rem; color: #58a6ff; }
        input { width: 100%; padding: 10px; margin: 5px 0 15px 0; background: #0d1117; border: 1px solid #30363d; color: white; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #238636; border: none; color: white; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #2ea043; }
        .footer { font-size: 0.8rem; text-align: center; color: #8b949e; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>System Login</h2>
        <form action="trap.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="off">
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit">Authenticate</button>
        </form>
        <div class="footer">Authorized Access Only. All activities are logged.</div>
    </div>
</body>
</html>
