<?php
session_start();

include 'users.php';

if(!isset($_SESSION['logged']) && !($_SESSION['logged'] === true)) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Logout
    if (isset($_POST['logout'])) {
        $_SESSION['logged'] = false;
        header('Location: login.php');
        exit;
    }

    // Elimina tutta la sessione
    if (isset($_POST['delete_session'])) {
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Benvenuto nella tua home page!</h1>
    <p>Sei loggato correttamente.</p>
    <?php
    //dati utente
    foreach ($info as $username => $details) {
        if (isset($_SESSION["users_extra"]) && array_key_exists($username, $_SESSION["users_extra"])) {
            echo "<h2>Utente registrato: " . htmlspecialchars($username) . "</h2>";
            echo "<ul>";
            foreach ($details as $key => $value) {
                echo "<li>" . htmlspecialchars(ucfirst($key)) . ": " . htmlspecialchars($value) . "</li>";
            }
            echo "</ul>";
        }
    }


    ?>

    <form action="logout.php" >
        <button type="submit">Logout</button>
    </form>

    <form action="delete.php">
        <!-- ELIMINA TUTTA LA SESSIONE -->
        <button name="delete_session" type="submit">Elimina la sessione</button>
    </form>
    
    <?php
    var_dump($_SESSION);
    ?>
</body>
</html>