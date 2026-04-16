# CRUD App Utenti

Questa è una semplice applicazione CRUD per la gestione di utenti, realizzata con un frontend HTML/CSS/JavaScript e un backend PHP che espone una REST API verso una tabella MySQL.

## Struttura del progetto

- `index.html` - Interfaccia utente con form e tabelle per creare, leggere, aggiornare ed eliminare utenti.
- `utenti.php` - API PHP che gestisce le richieste `GET`, `POST`, `PUT` e `DELETE` sulla tabella `persona`.

## Funzionalità

- Visualizzare tutti gli utenti
- Cercare utenti per nome (corrispondenza esatta)
- Aggiungere un nuovo utente
- Modificare un utente esistente
- Eliminare un utente

## Requisiti

- PHP con supporto PDO
- MySQL/MariaDB
- Server locale (es. AMPPS, XAMPP, MAMP)

## Configurazione del database

1. Crea il database `Web_utenti`.
2. Crea la tabella `persona` con la struttura seguente:

```sql
CREATE DATABASE IF NOT EXISTS Web_utenti;
USE Web_utenti;

CREATE TABLE IF NOT EXISTS persona (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL
);
```

3. Verifica le credenziali di accesso al database in `utenti.php`:

- host: `localhost`
- nome database: `Web_utenti`
- username: `app_user`
- password: `""` (vuota)

Se usi altre credenziali, aggiorna le variabili all’inizio di `utenti.php`.

## Come usare

1. Avvia il server locale e posiziona il progetto nella cartella del server web.
2. Apri `index.html` nel browser oppure visita l’URL locale corrispondente.
3. Usa l’interfaccia per gestire gli utenti:
   - `Aggiungi Utente` per creare un nuovo record
   - `Vedi Tutti` per caricare tutti gli utenti
   - `Cerca` per filtrare per nome
   - `Modifica Utente` per aggiornare nome e email usando l’ID
   - `Elimina Utente` per cancellare un record tramite ID

## Endpoints API

- `GET utenti.php` - restituisce tutti gli utenti
- `POST utenti.php` - crea un nuovo utente
- `PUT utenti.php` - aggiorna un utente esistente
- `DELETE utenti.php` - elimina un utente

## Note

- Il frontend utilizza `fetch()` su `http://localhost/workspace/crud_app/utenti.php`; se cambi percorso o host, aggiorna la costante `API_URL` in `index.html`.
- Il progetto non usa un framework, quindi è ideale per imparare il funzionamento base di una REST API PHP.
