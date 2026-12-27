<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  
    <form action="proses_login.php" method="post">
        <label for="username">Username</label><br>
        <input type="text" name="username" id="username" maxlength="50" required autofocus><br>
        <label for="password">Password</label><br>
        <input type="password" name="password" id="password" maxlength="100" required><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>