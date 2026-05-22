<?php
session_start();
// Connessione al database
$connection = new mysqli("localhost", "root", "", "palestra");
if ($connection->connect_error) {
  die("Connessione al server fallita: " . $connection->connect_error);
}
?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CREAMUSCLE - Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/home.css?v=2" />
  </head>
  <body>
    <header class="site-header">
      <div class="container header-inner">
        <a href="index.php" class="logo">
          <span class="logo-mark"></span>
          <span class="logo-text">CREAMUSCLE</span>
        </a>
        <nav class="main-nav">
          <a href="index.php" class="nav-link active">Home</a>
          <a href="shop.php" class="nav-link">Shop</a>
          <a href="abbonamenti.PHP" class="nav-link">Abbonamenti</a>
          <a href="contatti.php" class="nav-link">Contatti</a>
        </nav>
        <div class="header-auth">
          <?php
          // Controlla se l'utente risulta loggato:
          // - con sessione PHP attiva ($_SESSION['utente'])
          // - oppure con cookie del token ($_COOKIE['token-utente'])
          if (isset($_SESSION['utente']) or isset($_COOKIE['token-utente'])) {

            // Usa il token del cookie se esiste; altrimenti usa quello in sessione; se mancano entrambi mette null
            $token = $_COOKIE['token-utente'] ?? $_SESSION['token'] ?? null;

            // Prepara la query SQL che cerca l'utente avente quel token
            $qSelectToken = "SELECT * FROM utenti WHERE token = '$token'";

            // Esegue la query sul database e salva il risultato in $ris
            $ris = $connection->query($qSelectToken);

            // Se la sessione manca ma il token è valido, ricrea la sessione (auto login)
            if (!isset($_SESSION['utente']) && $ris && $ris->num_rows > 0) {
              $row = $ris->fetch_assoc();
              $_SESSION['utente'] = $row['Nome'];
              $_SESSION['token'] = $row['token'];
            }

            if (isset($_SESSION['utente'])) {
              // Stampa nell'header il messaggio di benvenuto usando il nome in sessione
              echo "<a href='profilo.php' class='btn btn-outline btn-small' title='Vai al tuo profilo'>Benvenuto&nbsp;<b>" . $_SESSION['utente'] . "</b></a>";
              // Stampa il pulsante/link per effettuare il logout
              echo "<a href='PHP/logout.php' class='btn btn-outline btn-small'>Logout</a>";
            } else {
              // Token non valido o non trovato: mostra login/registrazione
              echo "<a href='LogHTML.html' class='btn btn-outline btn-small'>Login</a>";
              echo "<a href='register.html' class='btn btn-primary btn-small'>Registrati</a>";
            }
          } else {
            echo "<a href='LogHTML.html' class='btn btn-outline btn-small'>Login</a>";
            echo "<a href='register.html' class='btn btn-primary btn-small'>Registrati</a>";
          }
          ?>
          
        </div>
      </div>
    </header>

    <main>
      <!-- HERO -->
      <section class="hero">
        <div class="container hero-inner">
          <div class="hero-content">
            <p class="hero-kicker">Fitness &amp; Performance</p>
            <h1 class="hero-title">CREAMUSCLE</h1>
            <p class="hero-subtitle">
              La palestra ideale per chi vuole superare i propri limiti e
              trasformare il proprio corpo.
            </p>
            <p class="hero-description">
              In Creamuscle trovi sala pesi attrezzata, coaching dedicato e
              programmi personalizzati per massa, definizione e performance.
              Allenati in un ambiente moderno, motivante e seguito da trainer
              qualificati.
            </p>
            <ul class="hero-points">
              <li>Piani di allenamento su misura</li>
              <li>Trainer esperti sempre disponibili</li>
              <li>Community che ti spinge a migliorare</li>
            </ul>
            <div class="hero-actions">
              <a href="abbonamenti.PHP" class="btn btn-primary"
                >Abbonati ora</a
              >
              <a href="#about" class="btn btn-outline">Scopri la palestra</a>
            </div>
          </div>
        </div>
      </section>

      <!-- PHOTO SECTION (placeholder) -->
      <section id="photo" class="section">
        <div class="container">
          <h2 class="section-title">Photo</h2>
          <p class="section-lead">
            Alcuni momenti della nostra community: energia, tecnica e risultati concreti.
          </p>
          <div class="photo-grid">
            <div class="photo-card"><img src="Foto/danny2.jpg" alt="Allenamento in sala pesi"></div>
            <div class="photo-card"><img src="Foto/presti2.jpg" alt="Sessione con trainer"></div>
            <div class="photo-card"><img src="Foto/cinciu.jpg" alt="Atleta durante esercizio"></div>
          </div>
        </div>
      </section>

      <!-- ABOUT SECTION -->
      <section id="about" class="section section-alt">
        <div class="container about-grid">
          <div>
            <h2 class="section-title">Noi</h2>
            <p>
              Creamuscle è una palestra moderna con attrezzature di ultima
              generazione, corsi personalizzati e trainer qualificati. Il nostro
              obiettivo è accompagnarti passo dopo passo verso i tuoi risultati.
            </p>
            <p>
              Che tu voglia aumentare la massa muscolare, dimagrire o migliorare
              le performance sportive, abbiamo il programma giusto per te.
            </p>
          </div>
          <div class="about-highlight">
            <h3>Perché scegliere noi</h3>
            <ul>
              <li>Programmi su misura per ogni livello</li>
              <li>Ambiente professionale ma familiare</li>
              <li>Orari flessibili e ampi spazi</li>
            </ul>
          </div>
        </div>
      </section>
    </main>

    <footer class="site-footer">
      <div class="container footer-inner">
        <span>© 2026 Creamuscle Gym. Tutti i diritti riservati.</span>
        <span class="footer-page-indicator">01</span>
      </div>
    </footer>
  </body>
  </html>

