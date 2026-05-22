<!DOCTYPE html>
<html>
<head>
    <title>Inserimento dati del cliente</title>
</head>
<body>
    <?php
    // Connessione al database
    $connection = new mysqli("localhost", "root", "", "palestra"); // Connessione al database (localhost è il server, root è l'utente, "" è la password se presente, palestra è il nome del database)
    if ($connection->connect_error) {
        die("Connessione al server fallita: " . $connection->connect_error);
    }

    // Recupero dati dal form di registrazione (le variabili nn devono uguali a quelle del database)
    $Nome = $_POST["register-name"];
    $Cognome = $_POST["register-cognome"];
    $Email = $_POST["register-email"];
    $Password = $_POST["register-password"];
    $Eta = $_POST["register-eta"];
    $Telefono = $_POST["register-telefono"];
    $Conferma_Password = $_POST["register-password-confirm"];

    // Query SQL
    $query_balorda = "INSERT INTO utenti (Nome, Cognome, Gmail, Password, Eta, Telefono, Conferma_pass)
                      VALUES ('$Nome', '$Cognome', '$Email', '$Password', '$Eta', '$Telefono', '$Conferma_Password')"; // Inserimento dei dati nel database

    // Esecuzione della query
    if ($connection->query($query_balorda) === TRUE)  { // Se la query è eseguita con successo, viene visualizzato un messaggio di successo
        echo "Dati inseriti con successo";

        header("Location: ../index.php");
    } else { // Se la query non è eseguita con successo, viene visualizzato un messaggio di errore
        echo "Errore: " . $connection->error;
    }

    ?>
</body>
</html>
