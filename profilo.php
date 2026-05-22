<?php
session_start();
// Connessione al database
$connection = new mysqli("localhost", "root", "", "palestra");
if ($connection->connect_error) {
  die("Connessione al server fallita: " . $connection->connect_error);
}
?>

<?php
// Recupera i dati dell'utente attualmente loggato dalla sessione.
$qSelectUser = "SELECT * FROM utenti WHERE Nome = '{$_SESSION["utente"]}'"; // Query per selezionare l'utente con il nome in sessione
$ris = $connection->query($qSelectUser); // Esegue la query sul database e salva il risultato in $ris
$row = $ris->fetch_assoc(); // Recupera i dati dell'utente trovato
$Nome = $row['Nome']; // Salva il nome dell'utente in $Nome
$Cognome = $row['Cognome']; // Salva il cognome dell'utente in $Cognome
$Email = $row['Gmail']; // Salva l'email dell'utente in $Email
$Eta = $row['Eta']; // Salva la data di nascita dell'utente in $Eta
$Telefono = $row['Telefono']; // Salva il numero di telefono dell'utente in $Telefono
$Password = $row['Password']; // Salva la password dell'utente in $Password
$Conferma_Pass = $row['Conferma_pass']; // Salva la conferma della password dell'utente in $Conferma_Password
?>


<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CREAMUSCLE - Profilo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/profilo.css" />
  </head>
  <body>
    <header class="site-header">
      <div class="container header-inner">
        <a href="index.php" class="logo">
          <span class="logo-mark"></span>
          <span class="logo-text">CREAMUSCLE</span>
        </a>
        <nav class="main-nav">
          <a href="index.php" class="nav-link">Home</a>
          <a href="#" class="nav-link active">Profilo</a>
        </nav>
      </div>
    </header>

    <main>
      <section class="section">
        <div class="container profile-container">
          <h1 class="page-title">Il mio profilo</h1>
          <div class="auth-card profile-card">
            <h3>Modifica i tuoi dati</h3>
            <!-- Form di aggiornamento profilo: invia i dati a modificheP.php -->
            <form method="post" action="PHP/modificheP.php">
              <div class="form-row">
                <div class="form-field">
                  <label for="nome">Nome</label>
                  <input type="text" id="nome" name="nome" value="<?php echo $Nome; ?>" />
                </div>
                <div class="form-field">
                  <label for="cognome">Cognome</label>
                  <input type="text" id="cognome" name="cognome" value="<?php echo $Cognome; ?>" />
                </div>
              </div>

              <div class="form-field">
                <label for="email">Email</label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  value="<?php echo $Email; ?>"
                />
              </div>

              <div class="form-row">
                <div class="form-field">
                  <label for="eta">Data di nascita</label>
                  <input type="date" id="eta" name="eta" value="<?php echo $Eta; ?>" />
                </div>
                <div class="form-field">
                  <label for="telefono">Numero di telefono</label>
                  <input
                    type="tel"
                    id="telefono"
                    name="telefono"
                    value="<?php echo $Telefono; ?>"
                  />
                </div>
              </div>

              <div class="form-row">
                <div class="form-field">
                  <label for="password">Nuova password</label>
                  <input
                    type="password"
                    id="password"
                    name="password"
                    value="<?php echo $Password; ?>"
                  />
                </div>
                <div class="form-field">
                  <label for="conferma-password">Conferma password</label>
                  <input
                    type="password"
                    id="conferma-password"
                    name="conferma-password"
                    value="<?php echo $Conferma_Pass; ?>"
                  />
                </div>
              </div>
              <div class="form-field">
                <label for="mostra-password" class="checkbox toggle-password">
                  <!--
                    Checkbox collegata all'id "mostra-password".
                    Quando viene selezionata/deselezionata, l'evento onclick controlla this.checked:
                    - se true: imposta type="text" e rende visibili i caratteri inseriti;
                    - se false: ripristina type="password" e nasconde i caratteri.
                    L'istruzione agisce su entrambi i campi:
                    - "password" (nuova password)
                    - "conferma-password" (conferma della password)
                    In questo modo i due input restano sempre sincronizzati.
                  -->
                  <input
                    type="checkbox"
                    id="mostra-password"
                    onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'; document.getElementById('conferma-password').type = this.checked ? 'text' : 'password';"
                  />
                  Mostra password
                </label>
              </div>

              <div class="profile-actions">
                <button type="submit" id="salva-modifiche" class="btn btn-primary btn-full">
                  Salva modifiche
                </button>
                <a href="index.php" class="btn btn-secondary btn-full">Annulla</a>
              </div>
            </form>
          </div>
        </div>
      </section>
    </main>

    <script>
      document.getElementById("salva-modifiche").addEventListener("click", function () {
        alert("Modifiche salvate con successo!");
      });
    </script>

    <footer class="site-footer">
      <div class="container footer-inner">
        <span>© 2026 Creamuscle Gym. Tutti i diritti riservati.</span>
        <span class="footer-page-indicator">02</span>
      </div>
    </footer>
  </body>
</html>
