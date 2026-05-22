<?php
session_start();
?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CREAMUSCLE - Contatti</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/contatti.css?v=2" />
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
          <a href="shop.php" class="nav-link">Shop</a>
          <a href="abbonamenti.PHP" class="nav-link">Abbonamenti</a>
          <a href="contatti.php" class="nav-link active">Contatti</a>
        </nav>
        <div class="header-auth">
          <?php
          if (isset($_SESSION['utente'])) {
            echo "<a href='profilo.php' class='btn btn-outline btn-small' title='Vai al tuo profilo'>Benvenuto&nbsp;<b>" . $_SESSION['utente'] . "</b></a>";
            echo "<a href='PHP/logout.php' class='btn btn-outline btn-small'>Logout</a>";
          } else {
            echo "<a href='LogHTML.html' class='btn btn-outline btn-small'>Login</a>";
            echo "<a href='register.html' class='btn btn-primary btn-small'>Registrati</a>";
          }
          ?>
        </div>
      </div>
    </header>

<?php
    if (isset($_SESSION['utente'])) {
?>
    <main>
      <section class="contact-section">
        <div class="container">
          <h1 class="page-title">CONTACT</h1>

          <div class="contact-layout">
            <form class="contact-form">
              <div class="form-field">
                <label for="contact-nome">Nome</label>
                <input
                  id="contact-nome"
                  name="nome"
                  type="text"
                  placeholder="Il tuo nome"
                  required
                />
              </div>

              <div class="form-field">
                <label for="contact-email">Email</label>
                <input
                  id="contact-email"
                  name="email"
                  type="email"
                  placeholder="nome@example.com"
                  required
                />
              </div>

              <div class="form-field">
                <label for="contact-oggetto">Oggetto</label>
                <input
                  id="contact-oggetto"
                  name="oggetto"
                  type="text"
                  placeholder="Come possiamo aiutarti?"
                />
              </div>

              <div class="form-field">
                <label for="contact-messaggio">Messaggio</label>
                <textarea
                  id="contact-messaggio"
                  name="messaggio"
                  rows="5"
                  placeholder="Scrivi qui il tuo messaggio"
                  required
                ></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-full">
                Invia messaggio
              </button>
            </form>

            <div class="contact-info-grid">
              <div class="info-card">
                <h3>Email</h3>
                <p>info@edoardo_pt@gmail.com</p>
              </div>
              <div class="info-card">
                <h3>Telefono</h3>
                <p>+39 346 5874 911</p>
              </div>
              <div class="info-card">
                <h3>Indirizzo</h3>
                <p>Via della Palestra, 123<br />Roma, Italia</p>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
<?php
    } else {
?>
    <main class="auth-guard-main">
      <section class="auth-guard-section">
        <div class="auth-guard-card">
          <h1 class="auth-guard-title">Accesso non effettuato</h1>
          <p class="auth-guard-text">
            Non hai effettuato l&apos;accesso. Se vuoi usufruire di questa pagina,
            effettua il login o registrati.
          </p>
          <div class="auth-guard-actions">
            <a href="index.php" class="btn btn-primary">Torna alla Home</a>
            <a href="LogHTML.html" class="btn btn-outline">Vai al Login</a>
          </div>
        </div>
      </section>
    </main>
<?php
    }
?>

    <footer class="site-footer">
      <div class="container footer-inner">
        <span>© 2026 Creamuscle Gym. Tutti i diritti riservati.</span>
        <span class="footer-page-indicator">04</span>
      </div>
    </footer>
  </body>
  </html>

