<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body class="login-page">
    <div class="login-box">
        <h2>Login</h2>
        <form action="proses_login.php" method="post">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" maxlength="50" required autofocus>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" maxlength="100" required>

            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>
