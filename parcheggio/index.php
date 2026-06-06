<?php
/*
    FILE: index.php
    Questa è la pagina principale del programma.
    Mostra:
    1) il modulo per creare il parcheggio
    2) la mappa dei posti
    3) i moduli per parcheggiare e rimuovere auto
    4) le statistiche
*/

include("config.php");

// Leggo la tariffa attuale dal database.
$ris_tariffa = $conn->query("SELECT tariffa_oraria FROM configurazione WHERE id = 1");
$dati_tariffa = $ris_tariffa->fetch_assoc();
$tariffa = $dati_tariffa['tariffa_oraria'];

// Calcolo le statistiche principali.
$totale_posti = $conn->query("SELECT COUNT(*) AS totale FROM posti")->fetch_assoc()['totale'];
$posti_occupati = $conn->query("SELECT COUNT(*) AS occupati FROM posti WHERE stato = 1")->fetch_assoc()['occupati'];
$posti_liberi = $totale_posti - $posti_occupati;

// Evito divisione per zero se il parcheggio non è ancora stato creato.
if ($totale_posti > 0) {
    $percentuale = ($posti_occupati / $totale_posti) * 100;
} else {
    $percentuale = 0;
}

// Calcolo l'incasso totale sommando gli importi della tabella movimenti.
$incasso = $conn->query("SELECT SUM(importo) AS totale FROM movimenti")->fetch_assoc()['totale'];
if ($incasso == NULL) {
    $incasso = 0;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Parcheggio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="contenitore">

    <h1>Gestione Parcheggio</h1>
    <!-- SEZIONE CONFIGURAZIONE PARCHEGGIO -->
    <div class="scheda">
        <h2>1. Configura parcheggio</h2>

        <form method="POST" action="crea_parcheggio.php" class="form-griglia">
            <label>
                Numero piani
                <input type="number" name="piani" min="1" required>
            </label>

            <label>
                Posti per piano
                <input type="number" name="posti" min="1" required>
            </label>

            <label>
                Tariffa oraria €
                <input type="number" name="tariffa" min="0.50" step="0.50" value="<?php echo $tariffa; ?>" required>
            </label>

            <button type="submit">Crea / Ricrea parcheggio</button>
        </form>

        <p class="nota">Attenzione: ricreando il parcheggio vengono cancellati posti e storico.</p>
    </div>

    <!-- SEZIONE STATISTICHE -->
    <div class="statistiche">
        <div class="stat-box">
            <span>Totale posti</span>
            <strong><?php echo $totale_posti; ?></strong>
        </div>
        <div class="stat-box">
            <span>Occupati</span>
            <strong><?php echo $posti_occupati; ?></strong>
        </div>
        <div class="stat-box">
            <span>Liberi</span>
            <strong><?php echo $posti_liberi; ?></strong>
        </div>
        <div class="stat-box">
            <span>Occupazione</span>
            <strong><?php echo round($percentuale, 1); ?>%</strong>
        </div>
        <div class="stat-box">
            <span>Incasso</span>
            <strong>€ <?php echo number_format($incasso, 2, ',', '.'); ?></strong>
        </div>
    </div>

    <!-- SEZIONE MAPPA PARCHEGGIO -->
    <div class="scheda">
        <h2>2. Mappa parcheggio</h2>

        <?php
        // Leggo tutti i posti ordinati per piano e numero posto.
        $result = $conn->query("SELECT * FROM posti ORDER BY piano, numero_posto");

        // Creo un array vuoto che userò per dividere i posti per piano.
        $piani = [];

        // Scorro tutti i posti trovati nel database.
        while ($row = $result->fetch_assoc()) {
            // Inserisco ogni posto dentro il proprio piano.
            $piani[$row['piano']][] = $row;
        }

        // Se non ci sono posti, mostro un messaggio.
        if ($totale_posti == 0) {
            echo "<p>Parcheggio non ancora configurato.</p>";
        }

        // Stampo i posti divisi per piano.
        foreach ($piani as $numero_piano => $posti_del_piano) {
            echo "<div class='piano'>";
            echo "<h3>Piano " . $numero_piano . "</h3>";

            echo "<div class='posti'>";

            foreach ($posti_del_piano as $posto) {
                // Scelgo la classe CSS in base allo stato del posto.
                if ($posto['stato'] == 0) {
                    $classe = "libero";
                    $testo = "Libero";
                } else {
                    $classe = "occupato";
                    $testo = "Targa: " . $posto['targa'] . " - Ore: " . $posto['ore'];
                }

                echo "<div class='posto " . $classe . "' title='" . $testo . "'>";
                echo $posto['numero_posto'];
                echo "</div>";
            }

            echo "</div>";
            echo "</div>";
        }
        ?>

        <div class="legenda">
            <span><b class="quadrato verde"></b> Libero</span>
            <span><b class="quadrato rosso"></b> Occupato</span>
        </div>
    </div>

    <!-- SEZIONE GESTIONE AUTO -->
    <div class="due-colonne">
        <div class="scheda">
            <h2>3. Parcheggia auto</h2>

            <form method="POST" action="parcheggia.php">
                <label>Piano</label>
                <input type="number" name="piano" min="1" required>

                <label>Posto</label>
                <input type="number" name="posto" min="1" required>

                <label>Targa</label>
                <input type="text" name="targa" placeholder="Esempio: AB123CD" required>

                <label>Ore previste</label>
                <input type="number" name="ore" min="1" required>

                <button type="submit">Parcheggia</button>
            </form>
        </div>

        <div class="scheda">
            <h2>4. Rimuovi auto</h2>

            <form method="POST" action="rimuovi.php">
                <label>Piano</label>
                <input type="number" name="piano" min="1" required>

                <label>Posto</label>
                <input type="number" name="posto" min="1" required>

                <button type="submit" class="secondario">Rimuovi e calcola importo</button>
            </form>
        </div>
    </div>

    <!-- SEZIONE STORICO -->
    <div class="scheda">
        <h2>5. Ultime auto uscite</h2>

        <?php
        // Leggo gli ultimi 10 movimenti dallo storico.
        // Ordino per id decrescente: così funziona anche se nel database vecchio manca data_uscita.
        $movimenti = $conn->query("SELECT * FROM movimenti ORDER BY id DESC LIMIT 10");

        if ($movimenti->num_rows == 0) {
            echo "<p>Nessun movimento registrato.</p>";
        } else {
            echo "<table>";
            echo "<tr>";
            echo "<th>Data uscita</th>";
            echo "<th>Piano</th>";
            echo "<th>Posto</th>";
            echo "<th>Targa</th>";
            echo "<th>Ore</th>";
            echo "<th>Importo</th>";
            echo "</tr>";

            while ($m = $movimenti->fetch_assoc()) {
                echo "<tr>";
                // Se nel database esiste data_uscita la mostro, altrimenti metto un trattino.
                if (isset($m['data_uscita'])) {
                    echo "<td>" . $m['data_uscita'] . "</td>";
                } else {
                    echo "<td>-</td>";
                }
                echo "<td>" . $m['piano'] . "</td>";
                echo "<td>" . $m['numero_posto'] . "</td>";
                echo "<td>" . $m['targa'] . "</td>";
                echo "<td>" . $m['ore'] . "</td>";
                echo "<td>€ " . number_format($m['importo'], 2, ',', '.') . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        }
        ?>
    </div>

</div>

</body>
</html>
