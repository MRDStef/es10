<?php
session_start();

if(isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    // Se l'utente è già loggato, reindirizza alla home
    header('Location: home.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'users.php';

    $username = $_POST['username'] ?? '';
    $pwd = $_POST['pwd'] ?? '';

    if (isset($users[$username]) && $users[$username] === $pwd) {
        // Login riuscito
        echo "Login riuscito! Benvenuto, " . htmlspecialchars($info[$username]['nome']) . " " . htmlspecialchars($info[$username]['cognome']) . ".";
        $_SESSION['logged'] = true;
        header('Location: home.php');
        exit;
    } else {
        echo "Errore: Username o password errati.";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="" method="POST">
        <label for="username">Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label for="pwd">Password:</label><br>
        <input type="password" name="pwd" required><br><br>

        <button type="submit">Login</button>

        <p>Non hai un account? <a href="register.php">Registrati qui</a></p>
    </form>
</body>
</html>