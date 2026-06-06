<?php
/*
    FILE: parcheggia.php
    Questo file viene eseguito quando inserisco un'auto in un posto.
    Controlla se il posto esiste e se è libero.
*/

include("config.php");

// Prendo i dati dal form.
$piano = $_POST['piano'];
$posto = $_POST['posto'];
$targa = $_POST['targa'];
$ore = $_POST['ore'];

// Tolgo eventuali spazi dalla targa e la rendo maiuscola.
$targa = strtoupper(trim($targa));

// Controllo che i dati siano validi.
if ($piano <= 0 || $posto <= 0 || $ore <= 0 || $targa == "") {
    die("Errore: dati non validi.");
}

// Cerco il posto scelto nel database.
$query = "SELECT * FROM posti WHERE piano = $piano AND numero_posto = $posto";
$result = $conn->query($query);

// Se non trovo nessuna riga, il posto non esiste.
if ($result->num_rows == 0) {
    die("Errore: il posto scelto non esiste.");
}

// Leggo i dati del posto trovato.
$row = $result->fetch_assoc();

// Se stato = 1, il posto è già occupato.
if ($row['stato'] == 1) {
    die("Errore: il posto è già occupato.");
}

// Per evitare problemi con apostrofi o caratteri strani, preparo la targa.
$targa = $conn->real_escape_string($targa);

// Aggiorno il posto: lo rendo occupato e salvo targa e ore.
$conn->query("UPDATE posti
              SET stato = 1, targa = '$targa', ore = $ore
              WHERE piano = $piano AND numero_posto = $posto");

// Torno alla pagina principale.
header("Location: index.php");
exit;
?>
