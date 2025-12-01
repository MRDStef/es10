<?php
// login.php
session_start();

include 'users.php';

if(isset($_SESSION['logged']) && $_SESSION['logged'] === true) {
    // Se l'utente è già loggato, reindirizza alla home
    header('Location: home.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $cognome = $_POST['cognome'] ?? '';
    $date = $_POST['date'] ?? '';
    $paese = $_POST['paese'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $email = $_POST['email'] ?? '';

    // Verifica se l'username esiste
    foreach ($users as $user => $pwd) {
        if ($user === $username) {
            // Username già esistente
            echo "Errore: Username già esistente. Scegli un altro username.";
            exit;
        }
    }

    // Aggiungi il nuovo utente
    $_SESSION["users_extra"][$username] = $_POST['pwd'];
    $_SESSION["info_extra"][$username] = [
        "nome"      => $nome,
        "cognome"   => $cognome,
        "date"      => $date,
        "paese"     => $paese,
        "telefono"  => $telefono,
        "email"     => $email
    ];

    // Reindirizza alla pagina di login dopo la registrazione
    header('Location: login.php');
    exit;
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invia Dati</title>
</head>
<body>
    <form action="" method="POST">
        <label for="username">Inserisci il tuo username:</label><br>
        <input type="text" name="username" required><br><br>

        <label for="pwd">Inserisci la tua password:</label><br>
        <input type="password" name="pwd" required><br><br>


        <label for="nome">Inserisci il tuo nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label for="cognome">Inserisci il tuo cognome:</label><br>
        <input type="text" name="cognome" required><br><br>

        <label for="date">Inserisci la tua data di nascita:</label><br>
        <input type="date" name="date" required><br><br>

        <label for="paese">Inserisci il paese in cui vivi:</label><br>
        <select name="paese" id="country">
        </select><br><br>

        <label for="telefono">Inserisci il tuo numero di telefono:</label><br>
        <input type="tel" name="telefono" required><br><br>

        <label for="email">Inserisci la tua email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Invia</button>

        <p>Hai già un account? <a href="login.php">Accedi</a></p>
    </form>



    <script>
        document.addEventListener('DOMContentLoaded', takeCountries);

        async function takeCountries(){
            const data = await fetch('https://restcountries.com/v3.1/all?fields=name');
            const countries = await data.json();
            console.log(countries);

            const select = document.querySelector('#country');
            countries.sort((a, b) => a.name.common.localeCompare(b.name.common));
            countries.forEach(country => {
                const option = document.createElement('option');
                option.value = country.name.common;
                option.textContent = country.name.common;
                select.appendChild(option);
            });
        }

    </script>
</body>
</html>