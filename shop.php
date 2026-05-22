<?php
session_start();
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
    <title>CREAMUSCLE - Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/shop.css" />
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
          <a href="shop.php" class="nav-link active">Shop</a>
          <a href="abbonamenti.PHP" class="nav-link">Abbonamenti</a>
          <a href="contatti.php" class="nav-link">Contatti</a>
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
      <section class="section shop-hero">
        <div class="container">
          <p class="shop-kicker">Nutrizione e Accessori</p>
          <h1 class="page-title">Shop Creamuscle</h1>
          <p class="shop-lead">
            Scopri una selezione di prodotti utili per supportare i tuoi
            allenamenti: proteine, accessori e abbigliamento tecnico.
          </p>
        </div>
      </section>

      <section class="section shop-section">
        <div class="container">
          <div class="shop-grid">
            <article class="product-card">
              <h2>Whey Protein 900g</h2>
              <p>
                Proteine del siero ad alto valore biologico, ideali nel
                post-workout.
              </p>
              <div class="product-bottom">
                <span class="price">39,90 EUR</span>
                <a href="checkout.php?product=whey-900" class="btn btn-primary btn-small">Ordina</a>
              </div>
            </article>

            <article class="product-card">
              <h2>Creatina Monoidrato</h2>
              <p>
                Supporta forza e prestazioni ad alta intensita durante i tuoi
                workout.
              </p>
              <div class="product-bottom">
                <span class="price">24,90 EUR</span>
                <a href="checkout.php?product=creatina-monoidrato" class="btn btn-primary btn-small">Ordina</a>
              </div>
            </article>

            <article class="product-card">
              <h2>Shaker Creamuscle</h2>
              <p>
                Shaker resistente con chiusura ermetica, perfetto per i tuoi
                integratori.
              </p>
              <div class="product-bottom">
                <span class="price">9,90 EUR</span>
                <a href="checkout.php?product=shaker-creamuscle" class="btn btn-primary btn-small">Ordina</a>
              </div>
            </article>

            <article class="product-card">
              <h2>T-Shirt Training</h2>
              <p>
                Maglia tecnica traspirante, comoda per sala pesi e allenamenti
                cardio.
              </p>
              <div class="product-bottom">
                <span class="price">19,90 EUR</span>
                <a href="checkout.php?product=tshirt-training" class="btn btn-primary btn-small">Ordina</a>
              </div>
            </article>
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
            Non hai effettuato l&apos;accesso. Se vuoi usufruire dello shop,
            effettua il login.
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
        <span class="footer-page-indicator">05</span>
      </div>
    </footer>
  </body>
</html>
