README - Avvio del progetto "Gestione Parcheggio"

Questo progetto è un piccolo gestionale web per un parcheggio multipiano.
La cartella del progetto si chiama:

parcheggio

Dentro questa cartella devono esserci direttamente i file PHP, CSS e il file del database.

------------------------------------------------------------
1. PROGRAMMI NECESSARI
------------------------------------------------------------

Per avviare il progetto serve XAMPP, che contiene:

- Apache, per far funzionare le pagine PHP;
- MySQL, per gestire il database;
- phpMyAdmin, per importare il file database.sql.

------------------------------------------------------------
2. DOVE METTERE LA CARTELLA
------------------------------------------------------------

Copia la cartella "parcheggio" dentro la cartella htdocs di XAMPP.

Il percorso dovrebbe essere simile a questo:

C:\xampp\htdocs\parcheggio

Dentro la cartella parcheggio devono esserci direttamente i file, per esempio:

C:\xampp\htdocs\parcheggio\index.php
C:\xampp\htdocs\parcheggio\config.php
C:\xampp\htdocs\parcheggio\style.css
C:\xampp\htdocs\parcheggio\database.sql

------------------------------------------------------------
3. AVVIARE XAMPP
------------------------------------------------------------

Apri XAMPP Control Panel e avvia:

- Apache
- MySQL

Devono diventare entrambi verdi.

------------------------------------------------------------
4. IMPORTARE IL DATABASE
------------------------------------------------------------

Apri il browser e vai su:

http://localhost/phpmyadmin

Poi segui questi passaggi:

1. Clicca su "Nuovo" oppure "New".
2. Crea un database chiamato:

parcheggio_db

3. Entra nel database appena creato.
4. Clicca su "Importa".
5. Scegli il file:

 database.sql

6. Premi "Esegui".

Dopo l'importazione dovrebbero comparire le tabelle del progetto.

------------------------------------------------------------
5. APRIRE IL PROGRAMMA
------------------------------------------------------------

Dopo aver importato il database, apri il browser e scrivi:

http://localhost/parcheggio/index.php

A questo punto dovrebbe comparire la pagina "Gestione Parcheggio".

------------------------------------------------------------
6. COME USARE IL PROGRAMMA
------------------------------------------------------------

1. Nella sezione "Configura parcheggio" inserisci:
   - numero di piani;
   - posti per piano;
   - tariffa oraria.

2. Premi "Crea / Ricrea parcheggio".

3. Nella mappa vedrai i posti:
   - verdi = liberi;
   - rossi = occupati.

4. Per parcheggiare un'auto inserisci:
   - piano;
   - posto;
   - targa;
   - ore previste.

5. Per rimuovere un'auto inserisci:
   - piano;
   - posto.

Il programma libera il posto e calcola l'importo da pagare in base alle ore inserite.

------------------------------------------------------------
7. ERRORI COMUNI
------------------------------------------------------------

Se la pagina non si apre:

- controlla che Apache sia avviato;
- controlla che la cartella sia dentro htdocs;
- controlla di aver scritto bene l'indirizzo:

http://localhost/parcheggio/index.php

Se compare un errore del database:

- controlla che MySQL sia avviato;
- controlla che il database si chiami esattamente parcheggio_db;
- controlla di aver importato correttamente il file database.sql.

------------------------------------------------------------
8. FILE PRINCIPALI
------------------------------------------------------------

index.php
Pagina principale del progetto. Mostra la mappa, i form, le statistiche e lo storico.

config.php
Serve per collegare il sito al database MySQL.

crea_parcheggio.php
Crea o ricrea i piani e i posti del parcheggio.

parcheggia.php
Registra un'auto in un posto libero.

rimuovi.php
Rimuove l'auto, libera il posto e calcola l'importo.

style.css
Contiene la grafica della pagina.

database.sql
Serve per creare il database e le tabelle necessarie.

------------------------------------------------------------
FINE README
------------------------------------------------------------
