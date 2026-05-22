<?php
session_start();
?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CREAMUSCLE - Abbonamenti</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/abbonamenti.css" />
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
          <a href="abbonamenti.PHP" class="nav-link active">Abbonamenti</a>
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
      <section class="pricing-section">
        <div class="container">
          <h1 class="page-title">ABBONAMENTI</h1>

          <div class="pricing-grid">
            <article class="pricing-card">
              <h2 class="pricing-name">Basic</h2>
              <p class="pricing-price">
                <span class="pricing-amount">€29</span>
                <span class="pricing-period">/ mese</span>
              </p>
              <ul class="pricing-features">
                <li>Accesso illimitato alla palestra</li>
                <li>Orari base 09:00–21:00</li>
                <li>Spogliatoi e docce</li>
                <li>Consulenza iniziale gratuita</li>
              </ul>
              <a href="#form-abbonamento" class="btn btn-outline"
                >Scegli Basic</a
              >
            </article>

            <article class="pricing-card pricing-card-featured">
              <div class="badge">Popolare</div>
              <h2 class="pricing-name">Premium</h2>
              <p class="pricing-price">
                <span class="pricing-amount">€49</span>
                <span class="pricing-period">/ mese</span>
              </p>
              <ul class="pricing-features">
                <li>Tutto del piano Basic</li>
                <li>Accesso 7/7 06:00–23:00</li>
                <li>Programma personalizzato</li>
                <li>2 sessioni PT al mese</li>
                <li>Accesso a corsi di gruppo</li>
              </ul>
              <a href="#form-abbonamento" class="btn btn-primary"
                >Scegli Premium</a
              >
            </article>

            <article class="pricing-card">
              <h2 class="pricing-name">VIP</h2>
              <p class="pricing-price">
                <span class="pricing-amount">€79</span>
                <span class="pricing-period">/ mese</span>
              </p>
              <ul class="pricing-features">
                <li>Tutto del piano Premium</li>
                <li>Personal Trainer dedicato</li>
                <li>Valutazione fisica mensile</li>
                <li>Area relax e benessere</li>
                <li>Inviti ad eventi esclusivi</li>
              </ul>
              <a href="#form-abbonamento" class="btn btn-outline"
                >Scegli VIP</a
              >
            </article>
          </div>
        </div>
      </section>

      <section id="form-abbonamento" class="subscription-form-section">
        <div class="container">
          <h2 class="section-title">Compila il form per abbonarti</h2>

          <form class="subscription-form">
            <div class="form-row">
              <div class="form-field">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text" required />
              </div>
              <div class="form-field">
                <label for="cognome">Cognome</label>
                <input id="cognome" name="cognome" type="text" required />
              </div>
            </div>

            <div class="form-row">
              <div class="form-field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required />
              </div>
              <div class="form-field">
                <label for="telefono">Telefono</label>
                <input id="telefono" name="telefono" type="tel" required />
              </div>
            </div>

            <div class="form-row">
              <div class="form-field">
                <label for="piano">Seleziona piano</label>
                <select id="piano" name="piano" required>
                  <option value="">Scegli un piano</option>
                  <option value="basic">Basic</option>
                  <option value="premium">Premium</option>
                  <option value="vip">VIP</option>
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-field">
                <label for="note">Note / obiettivi</label>
                <textarea
                  id="note"
                  name="note"
                  rows="4"
                  placeholder="Descrivi i tuoi obiettivi di allenamento"
                ></textarea>
              </div>
            </div>

            <div class="form-row form-row-inline">
              <label class="checkbox">
                <input type="checkbox" required />
                <span>Accetto l&apos;informativa sulla privacy</span>
              </label>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
              Conferma abbonamento
            </button>
          </form>

          <div class="info-columns">
            <div class="info-column">
              <h3>Metodi di pagamento</h3>
              <p>Carte, contanti, rid bancario e abbonamenti aziendali.</p>
            </div>
            <div class="info-column">
              <h3>Promozioni</h3>
              <p>Offerte speciali per studenti, coppie e gruppi di amici.</p>
            </div>
            <div class="info-column">
              <h3>Rinnovo</h3>
              <p>Rinnovo automatico mensile con possibilità di sospensione.</p>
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
            Non hai effettuato l&apos;accesso. Se vuoi usufruire degli abbonamenti,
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
        <span class="footer-page-indicator">02</span>
      </div>
    </footer>
  </body>
  </html>
