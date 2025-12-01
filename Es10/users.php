<?php
$users = [
    "admin" =>  "1234",
];

$info = [
    "admin" => [
        "nome"      => "Mario",
        "cognome"   => "Rossi",
        "date"      => "1990-01-01",
        "paese"     => "Italia",
        "telefono"  => "3333333333",
        "email"     => "email@example.com"
    ]
];

// Se nella sessione esistono utenti aggiunti da register.php, uniscili
if (isset($_SESSION["users_extra"])) {
    $users = array_merge($users, $_SESSION["users_extra"]);
}
if (isset($_SESSION["info_extra"])) {
    $info = array_merge($info, $_SESSION["info_extra"]);
}
?>
