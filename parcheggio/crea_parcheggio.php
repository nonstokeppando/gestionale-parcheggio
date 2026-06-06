<?php
/*
    FILE: crea_parcheggio.php
    Questo file viene eseguito quando invio il modulo "Configura Parcheggio".
    Cancella i vecchi posti e crea il nuovo parcheggio.
*/

include("config.php");

// Prendo i dati arrivati dal form.
$piani = $_POST['piani'];
$posti = $_POST['posti'];
$tariffa = $_POST['tariffa'];

// Controllo che i valori siano corretti.
if ($piani <= 0 || $posti <= 0 || $tariffa <= 0) {
    die("Errore: inserisci numeri maggiori di zero.");
}

// Cancello tutti i vecchi posti.
$conn->query("DELETE FROM posti");

// Cancello anche lo storico dei movimenti, perché sto ricreando il parcheggio.
$conn->query("DELETE FROM movimenti");

// Salvo la nuova tariffa oraria.
$conn->query("UPDATE configurazione SET tariffa_oraria = $tariffa WHERE id = 1");

// Creo i posti piano per piano.
for ($i = 1; $i <= $piani; $i++) {
    for ($j = 1; $j <= $posti; $j++) {
        // stato = 0 significa posto libero.
        $conn->query("INSERT INTO posti (piano, numero_posto, stato) VALUES ($i, $j, 0)");
    }
}

// Torno alla pagina principale.
header("Location: index.php");
exit;
?>
