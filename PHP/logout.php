<?php
// Connessione al database
$connection = new mysqli("localhost", "root", "", "palestra"); // Connessione al database (localhost è il server, root è l'utente, "" è la password se presente, palestra è il nome del database)
if ($connection->connect_error) {
    // Se la connessione fallisce, interrompe lo script mostrando l'errore
    die("Connessione al server fallita: " . $connection->connect_error);
}

// Avvia la sessione utente
session_start();

// Rimuove l'utente loggato dalla sessione
unset($_SESSION['utente']);

// Legge il token salvato nel cookie
$token2 = $_COOKIE["token-utente"];

// Azzera il token nel database (impostandolo a NULL) per effettuare il logout lato DB
$qUpdateToken = "UPDATE utenti SET token = NULL WHERE token = '$token2'";
$ris = $connection->query($qUpdateToken);

// Elimina il cookie del token impostando una scadenza nel passato
setcookie("token-utente", $_COOKIE["token-utente"], time() - 3600); //rimozione del cookie

// Distrugge completamente la sessione
session_destroy();

// Reindirizza l'utente alla pagina principale
echo '<script>window.location.replace("../index.php");</script>';

// Termina lo script
exit;
?>