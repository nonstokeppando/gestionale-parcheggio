<?php
/*
    FILE: config.php
    Questo file serve solo per collegarsi al database MySQL.
    Lo includiamo negli altri file con: include("config.php");
*/

// Dati di collegamento al database.
// Con XAMPP di solito sono questi:
$host = "localhost";
$utente = "root";
$password = "";
$database = "parcheggio_db";

// Creo la connessione al database.
$conn = new mysqli($host, $utente, $password, $database);

// Se la connessione non funziona, fermo il programma e mostro l'errore.
if ($conn->connect_error) {
    die("Connessione al database fallita: " . $conn->connect_error);
}

// Imposto i caratteri corretti per le lettere accentate.
$conn->set_charset("utf8mb4");

/*
    Piccolo controllo automatico.
    Serve per evitare l'errore:
    Unknown column 'data_uscita'.

    Se la tabella movimenti esiste ma manca la colonna data_uscita,
    la aggiungiamo automaticamente.
*/
$controllo_tabella = $conn->query("SHOW TABLES LIKE 'movimenti'");

if ($controllo_tabella && $controllo_tabella->num_rows > 0) {
    $controllo_colonna = $conn->query("SHOW COLUMNS FROM movimenti LIKE 'data_uscita'");

    if ($controllo_colonna && $controllo_colonna->num_rows == 0) {
        $conn->query("ALTER TABLE movimenti ADD data_uscita DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
    }
}

?>
