# Creamuscle Gym

Sito web per la palestra **Creamuscle**: fitness, performance e community. Progetto scolastico/prototipo con area utenti, abbonamenti e shop online.

## Descrizione

Creamuscle è una palestra moderna con sala pesi, coaching dedicato e programmi personalizzati. Il sito permette di:

- presentare i servizi e la palestra (home, galleria foto, chi siamo);
- registrarsi e accedere con account personale;
- consultare e scegliere i piani abbonamento;
- acquistare prodotti nello shop (integratori, abbigliamento tecnico);
- gestire il profilo utente e i contatti.

## Funzionalità

| Sezione | File principale | Descrizione |
|--------|-----------------|-------------|
| Home | `index.php` | Hero, galleria, presentazione palestra |
| Shop | `shop.php`, `checkout.php` | Catalogo prodotti e checkout |
| Abbonamenti | `abbonamenti.PHP` | Piani Basic, Premium e altri |
| Contatti | `contatti.php` | Informazioni e form contatti |
| Login | `LogHTML.html`, `PHP/login.php` | Accesso utente con sessione e token |
| Registrazione | `register.html`, `PHP/Cliente.php` | Creazione nuovo account |
| Profilo | `profilo.php`, `PHP/modificheP.php` | Visualizzazione e modifica dati |

## Stack tecnologico

- **Frontend:** HTML, CSS (font Poppins)
- **Backend:** PHP (sessioni, cookie, MySQLi)
- **Database:** MySQL (`palestra`)
- **Ambiente locale:** XAMPP (Apache + MySQL)

## Requisiti

- [XAMPP](https://www.apachefriends.org/) (o stack equivalente con Apache e MySQL)
- PHP 7.4+ (consigliato 8.x)
- Browser moderno

## Installazione

1. Clona o copia il progetto nella cartella `htdocs` di XAMPP, ad esempio:
   ```
   C:\xampp\htdocs\5H\Sitopalestra
   ```

2. Avvia **Apache** e **MySQL** dal pannello XAMPP.

3. Crea il database in phpMyAdmin (`http://localhost/phpmyadmin`):
   - Nome database: `palestra`
   - Importa lo schema da `database/palestra.sql` oppure esegui lo script SQL manualmente.

4. Verifica le credenziali di connessione nei file PHP (default XAMPP):
   - Host: `localhost`
   - Utente: `root`
   - Password: *(vuota)*
   - Database: `palestra`

5. Apri il sito nel browser:
   ```
   http://localhost/5H/Sitopalestra/index.php
   ```

## Struttura del progetto

```
Sitopalestra/
├── index.php              # Homepage
├── shop.php               # Shop
├── checkout.php           # Checkout
├── abbonamenti.PHP        # Piani abbonamento
├── contatti.php           # Contatti
├── profilo.php            # Profilo utente
├── register.html          # Registrazione
├── LogHTML.html           # Login
├── PHP/                   # Script backend (login, logout, CRUD utenti)
├── css/                   # Fogli di stile
├── Foto/                  # Immagini galleria (se presenti)
└── database/
    └── palestra.sql       # Schema database
```

## Database

Tabella principale: **`utenti`**

Campi usati dall'applicazione: `Nome`, `Cognome`, `Gmail`, `Password`, `Eta`, `Telefono`, `Conferma_pass`, `token`.

Lo script di creazione è in [`database/palestra.sql`](database/palestra.sql).

## Avvio rapido

```bash
# Dopo aver installato Git, dalla cartella del progetto:
git init
git add .
git commit -m "Initial commit: sito Creamuscle Gym"
git branch -M main
git remote add origin https://github.com/simone-melis17/creamuscle-gym.git
git push -u origin main
```

## Note

- Progetto pensato per ambiente di sviluppo locale (XAMPP).
- Le password nel database non sono hashate: adatto solo a scopi didattici/demo.
- Aggiungi le immagini nella cartella `Foto/` se non sono incluse nel repository.

## Licenza

Progetto didattico — definire la licenza se necessario (es. MIT).
