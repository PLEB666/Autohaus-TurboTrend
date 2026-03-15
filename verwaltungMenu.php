<!-- Alexandru Pop -->
<?php
session_start();

// Überprüfen, ob der Benutzer eingeloggt ist
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminLogin.php"); // Weiterleitung zur Login-Seite, wenn der Benutzer nicht eingeloggt ist
    exit();
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Menu</title>
    <link rel="stylesheet" href="styles.css"> <!-- Verknüpfung mit der CSS-Datei -->
</head>
<body>
    <div class="verwaltung-container">
        <!-- Button Panel -->
        <div class="button-panel">
            <!-- Buttons zum Laden verschiedener Datenbanken -->
            <button onclick="loadDatabase('auto')">Auto</button>
            <button onclick="loadDatabase('vertrag')">Vertrag</button>
            <button onclick="loadDatabase('angebot')">Angebot</button>
            <button onclick="loadDatabase('kunde')">Kunde</button>
            <button onclick="loadDatabase('ort')">Ort</button>
            <a href="logout.php" class="logout-btn">Logout</a> <!-- Logout-Link -->

            <div class="actionbutton-panel">
                <!-- Buttons zum Erstellen von Verträgen -->
                <button onclick="createContract()">Verkaufvertrag Erstellen</button>
                <button onclick="createPurchaseContract()">Kaufvertrag Erstellen</button>
            </div>
        </div>

        <!-- Content Panel -->
        <div class="content-panel" id="content-panel">
            <h2>Willkommen im Admin-Bereich</h2>
            <p>Wählen Sie eine Datenbank aus, um die Daten anzuzeigen.</p>
            <input type="text" id="search-bar" class="search-bar" onkeyup="filterTable()" placeholder="Suche in der Tabelle..."> <!-- Suchleiste -->
            <div id="table-container"></div> <!-- Container für die Tabelle -->
        </div>

<script>
    // Funktion zum Laden der Datenbank
    function loadDatabase(database) {
        const contentPanel = document.getElementById('content-panel');
        const tableContainer = document.getElementById('table-container');
        contentPanel.innerHTML = '<p>Lade Daten...</p>'; // Ladeanzeige

        // AJAX-Anfrage an den Server senden
        fetch(`loadDatabase.php?db=${database}`)
            .then(response => response.text())
            .then(data => {
                // Tabelle mit den geladenen Daten anzeigen
                contentPanel.innerHTML = `
                    <input type="text" id="search-bar" class="search-bar" onkeyup="filterTable()" placeholder="Suche in der Tabelle...">
                    <div id="table-container">${data}</div>
                `;
            })
            .catch(error => {
                // Fehlerbehandlung
                contentPanel.innerHTML = '<p>Fehler beim Laden der Daten.</p>';
                console.error('Error:', error);
            });
    }

    // Funktion zum Filtern der Tabelle
    function filterTable() {
        const searchInput = document.getElementById('search-bar').value.toLowerCase();
        const table = document.querySelector('#table-container table');
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) { // Überspringe die Kopfzeile
            const cells = rows[i].getElementsByTagName('td');
            let rowContainsSearchTerm = false;

            for (let j = 0; j < cells.length; j++) {
                if (cells[j].textContent.toLowerCase().includes(searchInput)) {
                    rowContainsSearchTerm = true;
                    break;
                }
            }

            rows[i].style.display = rowContainsSearchTerm ? '' : 'none'; // Zeilen ein- oder ausblenden
        }
    }

    // Funktion zum Erstellen eines Verkaufsvertrags
    function createContract() {
        const contentPanel = document.getElementById('content-panel');
        contentPanel.innerHTML = `
            <h2>Vertrag erstellen</h2>
            <div id="offer-table-container">
                <p>Lade verfügbare Autos...</p>
            </div>
            <form id="contract-form" style="margin-top: 20px;">
                <label for="customer-id">Kunden-ID (optional):</label>
                <input type="number" id="customer-id" name="customer-id" placeholder="Kunden-ID eingeben">
                
                <p>Oder Kundendaten eingeben:</p>
                
                <label for="customer-firstname">Vorname:</label>
                <input type="text" id="customer-firstname" name="customer-firstname">
                
                <label for="customer-lastname">Nachname:</label>
                <input type="text" id="customer-lastname" name="customer-lastname">
                
                <label for="customer-phone">Telefonnummer:</label>
                <input type="text" id="customer-phone" name="customer-phone">
                
                <label for="customer-email">Email:</label>
                <input type="email" id="customer-email" name="customer-email">
                
                <label for="car-id">Auto ID:</label>
                <input type="number" id="car-id" name="car-id" required readonly placeholder="Wählen Sie ein Auto aus der Tabelle">
                
                <label for="amount">Betrag (€):</label>
                <input type="number" id="amount" name="amount" required>
                
                <button type="button" onclick="submitContract()">Vertrag erstellen</button>
            </form>
        `;

        // Lade die verfügbaren Autos
        loadAvailableCars();
    }

    // Funktion zum Laden der verfügbaren Autos
    function loadAvailableCars() {
        fetch('loadAvailableCars.php')
            .then(response => response.text())
            .then(data => {
                const offerTableContainer = document.getElementById('offer-table-container');
                offerTableContainer.innerHTML = data;

                // Event-Listener für die Auswahl eines Autos
                const rows = document.querySelectorAll('.offer-row');
                rows.forEach(row => {
                    row.addEventListener('click', () => {
                        const carId = row.getAttribute('data-car-id');
                        document.getElementById('car-id').value = carId;
                    });
                });
            })
            .catch(error => {
                console.error('Fehler beim Laden der Autos:', error);
                document.getElementById('offer-table-container').innerHTML = '<p>Fehler beim Laden der Autos.</p>';
            });
    }

    // Funktion zum Absenden eines Verkaufsvertrags
    function submitContract() {
        const formData = new FormData(document.getElementById('contract-form'));

        fetch('createContract.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            const contentPanel = document.getElementById('content-panel');
            contentPanel.innerHTML = data;
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Funktion zum Erstellen eines Kaufvertrags
    function createPurchaseContract() {
        const contentPanel = document.getElementById('content-panel');
        contentPanel.innerHTML = `
            <h2>Kaufvertrag erstellen</h2>
            <div id="offer-table-container">
                <p>Lade Angebote...</p>
            </div>
            <form id="purchase-contract-form" style="margin-top: 20px;">
                <label for="car-id">Angebot Auto ID:</label>
                <input type="number" id="car-id" name="car-id" required readonly placeholder="Wählen Sie ein Auto aus der Tabelle">
                
                <label for="customer-id">Kunden-ID:</label>
                <input type="number" id="customer-id" name="customer-id" required readonly placeholder="Wird automatisch ausgefüllt">
                
                <label for="amount">Betrag (€):</label>
                <input type="number" id="amount" name="amount" required>
                
                <button type="button" onclick="submitPurchaseContract()">Kaufvertrag erstellen</button>
            </form>
        `;

        // Lade die Angebote aus der Datenbank
        fetch('loadOffers.php')
            .then(response => response.text())
            .then(data => {
                const offerTableContainer = document.getElementById('offer-table-container');
                offerTableContainer.innerHTML = data;

                // Füge Klick-Event für die Auswahl eines Autos hinzu
                const rows = document.querySelectorAll('.offer-row');
                rows.forEach(row => {
                    row.addEventListener('click', () => {
                        const carId = row.getAttribute('data-car-id');
                        const customerId = row.getAttribute('data-kid'); // Kunden-ID direkt aus dem Attribut

                        document.getElementById('car-id').value = carId;
                        document.getElementById('customer-id').value = customerId; // Zeige die Kunden-ID im sichtbaren Feld
                    });
                });
            })
            .catch(error => {
                document.getElementById('offer-table-container').innerHTML = '<p>Fehler beim Laden der Angebote.</p>';
                console.error('Error:', error);
            });
    }

    // Funktion zum Absenden eines Kaufvertrags
    function submitPurchaseContract() {
        const formData = new FormData(document.getElementById('purchase-contract-form'));

        fetch('createPurchaseContract.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            const contentPanel = document.getElementById('content-panel');
            contentPanel.innerHTML = data;
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
</script>
</body>
</html>