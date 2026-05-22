<?php
session_start();

// Lista dei prodotti disponibili nel checkout.
$products = [
  "whey-900" => [ // Chiave usata nella URL per identificare questo prodotto. Una chiave è un nome univoco per identificare un elemento in un array.
    "name" => "Whey Protein 900g", // Nome mostrato nel riepilogo checkout.
    "price" => 39.90, // Prezzo unitario in euro (formato numerico per i calcoli).
    "description" => "Proteine del siero ad alto valore biologico, ideali nel post-workout." // Testo descrittivo del prodotto. 
  ],
  "creatina-monoidrato" => [ // Slug del prodotto creatina. Uno slug è una versione breve e “pulita” di un nome, usata negli URL per identificare qualcosa. Di solito è il nome del prodotto in minuscolo e senza spazi.
    "name" => "Creatina Monoidrato", // Titolo visualizzato in checkout.
    "price" => 24.90, // Costo per una unita di prodotto.
    "description" => "Supporta forza e prestazioni ad alta intensita durante i tuoi workout." // Breve descrizione commerciale.
  ],
  "shaker-creamuscle" => [ // Slug dello shaker ufficiale Creamuscle.
    "name" => "Shaker Creamuscle", // Nome prodotto da mostrare all'utente.
    "price" => 9.90, // Prezzo base dello shaker.
    "description" => "Shaker resistente con chiusura ermetica, perfetto per i tuoi integratori." // Dettaglio utile prima dell'acquisto.
  ],
  "tshirt-training" => [ // Slug della maglietta tecnica.
    "name" => "T-Shirt Training", // Nome mostrato in riepilogo ordine.
    "price" => 19.90, // Prezzo unitario della maglia.
    "description" => "Maglia tecnica traspirante, comoda per sala pesi e allenamenti cardio." // Descrizione sintetica del capo.
  ]
];

// Legge il prodotto dalla URL; se manca usa whey-900 come default.
$selectedProductKey = isset($_GET["product"]) ? $_GET["product"] : "whey-900";
if (!array_key_exists($selectedProductKey, $products)) {
  // Se il codice prodotto non esiste, torna al prodotto di default.
  $selectedProductKey = "whey-900";
}

// Recupera i dati completi del prodotto scelto.
$selectedProduct = $products[$selectedProductKey];
// Quantita tra 1 e 10; default 1.
$quantity = isset($_GET["qty"]) ? max(1, min(10, (int)$_GET["qty"])) : 1;
// Costo spedizione fisso.
$shippingCost = 5.90;
// Calcolo subtotale e totale ordine.
$subtotal = $selectedProduct["price"] * $quantity;
$total = $subtotal + $shippingCost;

// Flag usato per mostrare il messaggio di ordine completato.
$orderPlaced = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Se il form viene inviato, considera l'ordine confermato.
  $orderPlaced = true;
}
?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CREAMUSCLE - Checkout</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/checkout.css" />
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

    <?php if (!isset($_SESSION["utente"])): ?>
      <main class="auth-guard-main">
        <section class="auth-guard-section">
          <div class="auth-guard-card">
            <h1 class="auth-guard-title">Per procedere devi accedere</h1>
            <p class="auth-guard-text">
              Effettua il login per completare il checkout e confermare il tuo ordine.
            </p>
            <div class="auth-guard-actions">
              <a href="shop.php" class="btn btn-outline">Torna allo Shop</a>
              <a href="LogHTML.html" class="btn btn-primary">Vai al Login</a>
            </div>
          </div>
        </section>
      </main>
    <?php else: ?>
      <main class="checkout-main">
        <section class="section checkout-hero">
          <div class="container">
            <p class="checkout-kicker">Checkout Sicuro</p>
            <h1 class="page-title">Completa il tuo ordine</h1>
            <p class="checkout-lead">
              Inserisci i dati di spedizione e pagamento. Il prodotto selezionato e
              il totale vengono aggiornati nel riepilogo qui sotto.
            </p>
            <p class="demo-notice">
              Checkout demo: nessun pagamento reale verra effettuato.
            </p>
          </div>
        </section>

        <?php if ($orderPlaced): ?>
          <section class="container">
            <div class="checkout-success">
              <h2>Ordine ricevuto!</h2>
              <p>
                Grazie, il tuo ordine per <strong><?php echo htmlspecialchars($selectedProduct["name"]); ?></strong>
                e stato registrato. Riceverai una conferma via email entro pochi minuti.
              </p>
              <a href="shop.php" class="btn btn-primary">Continua gli acquisti</a>
            </div>
          </section>
        <?php endif; ?>

        <section class="section checkout-section">
          <div class="container checkout-grid">
            <article class="checkout-card order-summary">
              <h2>Riepilogo ordine</h2>
              <div class="summary-product">
                <p class="summary-name"><?php echo htmlspecialchars($selectedProduct["name"]); ?></p>
                <p class="summary-description"><?php echo htmlspecialchars($selectedProduct["description"]); ?></p>
              </div>

              <div class="summary-line">
                <span>Prezzo unitario</span>
                <span><?php echo number_format($selectedProduct["price"], 2, ",", "."); ?> EUR</span>
              </div>
              <div class="summary-line">
                <span>Quantita</span>
                <span><?php echo $quantity; ?></span>
              </div>
              <div class="summary-line">
                <span>Subtotale</span>
                <span><?php echo number_format($subtotal, 2, ",", "."); ?> EUR</span>
              </div>
              <div class="summary-line">
                <span>Spedizione</span>
                <span><?php echo number_format($shippingCost, 2, ",", "."); ?> EUR</span>
              </div>
              <div class="summary-line total">
                <span>Totale</span>
                <span><?php echo number_format($total, 2, ",", "."); ?> EUR</span>
              </div>
              <a href="shop.php" class="btn btn-outline btn-small">Modifica prodotto</a>
            </article>

            <article class="checkout-card checkout-form-card">
              <h2>Dati di checkout</h2>
              <form method="post" action="checkout.php?product=<?php echo urlencode($selectedProductKey); ?>&qty=<?php echo $quantity; ?>" class="checkout-form">
                <div class="form-row">
                  <div class="form-field">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" required />
                  </div>
                  <div class="form-field">
                    <label for="cognome">Cognome</label>
                    <input type="text" id="cognome" name="cognome" required />
                  </div>
                </div>

                <div class="form-field">
                  <label for="email">Email</label>
                  <input type="email" id="email" name="email" required />
                </div>

                <div class="form-field">
                  <label for="telefono">Telefono</label>
                  <input type="tel" id="telefono" name="telefono" placeholder="+39 3XX XXX XXXX" required />
                </div>

                <div class="form-field">
                  <label for="indirizzo">Indirizzo di spedizione</label>
                  <input type="text" id="indirizzo" name="indirizzo" required />
                </div>

                <div class="form-row">
                  <div class="form-field">
                    <label for="citta">Citta</label>
                    <input type="text" id="citta" name="citta" required />
                  </div>
                  <div class="form-field">
                    <label for="cap">CAP</label>
                    <input type="text" id="cap" name="cap" pattern="[0-9]{5}" required />
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-field">
                    <label for="provincia">Provincia</label>
                    <input type="text" id="provincia" name="provincia" maxlength="2" required />
                  </div>
                  <div class="form-field">
                    <label for="quantita">Quantita</label>
                    <select id="quantita" name="quantita" onchange="window.location.href='checkout.php?product=<?php echo urlencode($selectedProductKey); ?>&qty=' + this.value;">
                      <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $i === $quantity ? "selected" : ""; ?>><?php echo $i; ?></option>
                      <?php endfor; ?>
                    </select>
                  </div>
                </div>

                <fieldset class="payment-methods">
                  <legend>Metodo di pagamento</legend>
                  <label class="payment-option">
                    <input type="radio" name="metodo_pagamento" value="card" checked />
                    Carta di credito / debito
                  </label>
                  <label class="payment-option">
                    <input type="radio" name="metodo_pagamento" value="paypal" />
                    PayPal
                  </label>
                  <label class="payment-option">
                    <input type="radio" name="metodo_pagamento" value="contrassegno" />
                    Contrassegno (+3,00 EUR)
                  </label>
                </fieldset>

                <div class="form-row">
                  <div class="form-field">
                    <label for="card-number">Numero carta</label>
                    <input type="text" id="card-number" name="card_number" placeholder="0000 0000 0000 0000" />
                  </div>
                  <div class="form-field">
                    <label for="card-holder">Intestatario carta</label>
                    <input type="text" id="card-holder" name="card_holder" />
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-field">
                    <label for="exp-date">Scadenza</label>
                    <input type="text" id="exp-date" name="exp_date" placeholder="MM/AA" />
                  </div>
                  <div class="form-field">
                    <label for="cvv">CVV</label>
                    <input type="password" id="cvv" name="cvv" maxlength="4" />
                  </div>
                </div>

                <div class="form-field">
                  <label for="note">Note per la consegna (opzionale)</label>
                  <textarea id="note" name="note" rows="3" placeholder="Citofono, piano, fasce orarie utili..."></textarea>
                </div>

                <label class="checkbox">
                  <input type="checkbox" name="privacy" required />
                  Accetto i termini di vendita e l&apos;informativa privacy.
                </label>

                <button type="submit" class="btn btn-primary btn-full">Conferma ordine</button>
              </form>
            </article>
          </div>
        </section>
      </main>
    <?php endif; ?>

    <footer class="site-footer">
      <div class="container footer-inner">
        <span>© 2026 Creamuscle Gym. Tutti i diritti riservati.</span>
        <span class="footer-page-indicator">06</span>
      </div>
    </footer>
  </body>
</html>
