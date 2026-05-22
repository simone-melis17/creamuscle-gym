<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php  

    // Avvia la sessione per poter salvare i dati dell'utente loggato
    session_start();

    // Connessione al database
    $connection = new mysqli("localhost", "root", "", "palestra"); // Connessione al database (localhost è il server, root è l'utente, "" è la password se presente, palestra è il nome del database)
    if ($connection->connect_error) {
        // Se la connessione fallisce, interrompe lo script mostrando l'errore
        die("Connessione al server fallita: " . $connection->connect_error);
    }

    // Recupera email e password inserite nel form di login
    $Email = $_POST["login-email"];
    $Password = $_POST["login-password"];

    // Query per cercare un utente con email e password corrispondenti
    $qLogin=" SELECT * FROM utenti WHERE utenti.Gmail='$Email' AND utenti.Password='$Password' ";

    // Esegue la query
    $ris=$connection->query($qLogin);
    
    if ($ris->num_rows>0) { // Se la query è eseguita con successo, viene visualizzato un messaggio di successo
        // Recupera i dati dell'utente trovato
        $row = $ris->fetch_assoc();
        $Nome = $row["Nome"];
        echo "Dati trovati con successo";

        // Salva il nome utente nella sessione
        $_SESSION["utente"] = $Nome;

        // Genera un token casuale per l'utente
        $token = (string) rand(0, 1000000);

        // Salva il token in un cookie valido per 1 ora su tutto il sito
        setcookie("token-utente", $token, time() + 3600, "/");

        // Aggiorna il token nel database per l'utente autenticato
        $qUpdateToken = "UPDATE utenti SET token = '$token' WHERE Gmail = '$Email'";
        $ris = $connection->query($qUpdateToken);

        // Salva il token anche nella sessione
        $_SESSION["token"] = $token;

        //quindi viene richiamata la pagina autorizzato.php
        header("Location: AccessV.php"); 
    } else { // Se la query non è eseguita con successo, viene visualizzato un messaggio di errore
        // Nessun utente trovato con quelle credenziali
        echo "Errore: Non trovo una corrispondenza" . $connection->error;
    }

?> 

</body>
</html>