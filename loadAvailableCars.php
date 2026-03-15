<!-- Alexandru Pop -->
<?php
// Verbindung zur SQLite-Datenbank herstellen
$pdo = new PDO('sqlite:autohaustb.db');

try {
    // SQL-Abfrage, um alle Autos abzurufen, die keinem Vertrag mit Typ 'Verkauf' zugeordnet sind
    $query = "
        SELECT 
            A.AId,                 -- Auto-ID
            A.Marke,               -- Marke des Autos
            A.Modell,              -- Modell des Autos
            A.Erstzulassung,       -- Erstzulassungsdatum
            A.Kilometerstand,      -- Kilometerstand des Autos
            A.Kraftstoffart,       -- Kraftstoffart (z. B. Benzin, Diesel)
            A.Leistung,            -- Leistung des Autos in PS
            A.Betrag,              -- Preis des Autos
            A.Ausstattungen        -- Zusätzliche Ausstattungen
        FROM 
            Auto A
        LEFT JOIN 
            Vertrag V ON A.AId = V.AId AND V.Typ = 'Verkauf' -- Verknüpfung mit Vertragstabelle, nur wenn Typ 'Verkauf'
        WHERE 
            V.AId IS NULL          -- Nur Autos ohne zugeordneten Verkaufsvertrag
    ";

    // SQL-Abfrage ausführen
    $stmt = $pdo->query($query);

    // Ergebnisse als assoziatives Array abrufen
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Überprüfen, ob Daten vorhanden sind
    if (count($data) > 0) {
        // HTML-Tabelle erstellen und Kopfzeile hinzufügen
        echo '<table>';
        echo '<tr>
                <th>Auto ID</th>          <!-- Spalte für Auto-ID -->
                <th>Marke</th>            <!-- Spalte für Marke -->
                <th>Modell</th>           <!-- Spalte für Modell -->
                <th>Erstzulassung</th>    <!-- Spalte für Erstzulassung -->
                <th>Kilometerstand</th>   <!-- Spalte für Kilometerstand -->
                <th>Kraftstoffart</th>    <!-- Spalte für Kraftstoffart -->
                <th>Leistung</th>         <!-- Spalte für Leistung -->
                <th>Betrag (€)</th>       <!-- Spalte für Preis -->
                <th>Ausstattungen</th>    <!-- Spalte für Ausstattungen -->
              </tr>';

        // Schleife durch die Ergebnisse, um jede Zeile der Tabelle zu erstellen
        foreach ($data as $row) {
            echo '<tr class="offer-row" data-car-id="' . $row['AId'] . '">
                    <td>' . htmlspecialchars($row['AId']) . '</td>                <!-- Auto-ID -->
                    <td>' . htmlspecialchars($row['Marke']) . '</td>            <!-- Marke -->
                    <td>' . htmlspecialchars($row['Modell']) . '</td>           <!-- Modell -->
                    <td>' . htmlspecialchars($row['Erstzulassung']) . '</td>    <!-- Erstzulassung -->
                    <td>' . htmlspecialchars($row['Kilometerstand']) . '</td>   <!-- Kilometerstand -->
                    <td>' . htmlspecialchars($row['Kraftstoffart']) . '</td>    <!-- Kraftstoffart -->
                    <td>' . htmlspecialchars($row['Leistung']) . '</td>         <!-- Leistung -->
                    <td>' . htmlspecialchars($row['Betrag']) . '</td>           <!-- Preis -->
                    <td>' . htmlspecialchars($row['Ausstattungen']) . '</td>    <!-- Ausstattungen -->
                  </tr>';
        }

        // Tabelle schließen
        echo '</table>';
    } else {
        // Nachricht anzeigen, wenn keine Autos gefunden wurden
        echo '<p>Keine verfügbaren Autos gefunden.</p>';
    }
} catch (PDOException $e) {
    // Fehlerbehandlung bei Datenbankzugriff
    echo '<p>Fehler beim Abrufen der Daten: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>