<?php
/*
    FILE: rimuovi.php
    Questo file viene eseguito quando un'auto esce dal parcheggio.
    Calcola il prezzo da pagare e libera il posto.
*/

include("config.php");

// Prendo piano e posto dal form.
$piano = $_POST['piano'];
$posto = $_POST['posto'];

// Controllo che siano numeri validi.
if ($piano <= 0 || $posto <= 0) {
    die("Errore: dati non validi.");
}

// Cerco il posto nel database.
$query = "SELECT * FROM posti WHERE piano = $piano AND numero_posto = $posto";
$result = $conn->query($query);

// Se non esiste, mostro errore.
if ($result->num_rows == 0) {
    die("Errore: il posto scelto non esiste.");
}

// Leggo il posto.
$row = $result->fetch_assoc();

// Se stato = 0, il posto è già libero.
if ($row['stato'] == 0) {
    die("Errore: il posto è già libero.");
}

// Prendo targa e ore salvate quando l'auto è entrata.
$targa = $row['targa'];
$ore = $row['ore'];

// Leggo la tariffa oraria dalla tabella configurazione.
$ris_tariffa = $conn->query("SELECT tariffa_oraria FROM configurazione WHERE id = 1");
$dati_tariffa = $ris_tariffa->fetch_assoc();
$tariffa = $dati_tariffa['tariffa_oraria'];

// Calcolo quanto deve pagare l'auto.
$importo = $ore * $tariffa;

// Preparo la targa per salvarla nello storico.
$targa = $conn->real_escape_string($targa);

// Salvo il movimento nello storico.
$conn->query("INSERT INTO movimenti (piano, numero_posto, targa, ore, tariffa_oraria, importo)
              VALUES ($piano, $posto, '$targa', $ore, $tariffa, $importo)");

// Libero il posto.
$conn->query("UPDATE posti
              SET stato = 0, targa = NULL, ore = NULL
              WHERE piano = $piano AND numero_posto = $posto");

// Torno alla pagina principale.
header("Location: index.php");
exit;
?>
