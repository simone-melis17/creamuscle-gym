<?php
session_start();
// Connessione al database
$connection = new mysqli("localhost", "root", "", "palestra");
if ($connection->connect_error) {
    die("Connessione al server fallita: " . $connection->connect_error);
}
?>

<?php
$qUpdateUser = "UPDATE utenti SET Nome = '{$_POST["nome"]}', Cognome = '{$_POST["cognome"]}', Gmail = '{$_POST["email"]}', Eta = '{$_POST["eta"]}', Telefono = '{$_POST["telefono"]}', Password = '{$_POST["password"]}', Conferma_pass = '{$_POST["password"]}' WHERE Nome = '{$_SESSION["utente"]}'";
$ris = $connection->query($qUpdateUser);
if ($ris) {
    echo "Modifiche salvate con successo";
    $_SESSION["utente"] = $_POST["nome"];
    header("Location: ../profilo.php");
} else {
    echo "Errore: " . $connection->error;
}
?>