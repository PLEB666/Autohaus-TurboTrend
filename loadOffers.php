<!-- Alexandru Pop -->
<?php
// Verbindung zur SQLite-Datenbank herstellen
$pdo = new PDO('sqlite:autohaustb.db');

// SQL-Abfrage, um alle Angebote zu laden, die noch keinem Kaufvertrag zugeordnet sind
$stmt = $pdo->query("
    SELECT Angebot.AnId, Angebot.KId, Angebot.Marke, Angebot.Modell, Angebot.Erstzulassung, Angebot.Kilometerstand, Angebot.Kraftstoffart, Angebot.Leistung, Angebot.Betrag, Angebot.Ausstattungen, Angebot.Datum
    FROM Angebot
    LEFT JOIN Vertrag ON Angebot.AnId = Vertrag.AId
    WHERE Vertrag.AId IS NULL
");

// Ergebnisse der Abfrage als assoziatives Array abrufen
$offers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Überprüfen, ob Angebote vorhanden sind
if (count($offers) > 0) {
    // HTML-Tabelle erstellen, um die Angebote anzuzeigen
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th>ID</th>'; // Spalte für Angebots-ID
    echo '<th>Kunden-ID</th>'; // Spalte für Kunden-ID
    echo '<th>Marke</th>'; // Spalte für die Marke des Fahrzeugs
    echo '<th>Modell</th>'; // Spalte für das Modell des Fahrzeugs
    echo '<th>Erstzulassung</th>'; // Spalte für das Erstzulassungsdatum
    echo '<th>Kilometerstand</th>'; // Spalte für den Kilometerstand
    echo '<th>Kraftstoffart</th>'; // Spalte für die Kraftstoffart
    echo '<th>Leistung (PS)</th>'; // Spalte für die Leistung in PS
    echo '<th>Betrag (€)</th>'; // Spalte für den Betrag in Euro
    echo '<th>Ausstattungen</th>'; // Spalte für die Ausstattungen
    echo '<th>Datum</th>'; // Spalte für das Datum des Angebots
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    // Schleife durch alle Angebote, um sie in der Tabelle anzuzeigen
    foreach ($offers as $offer) {
        // Jede Zeile der Tabelle repräsentiert ein Angebot
        echo '<tr class="offer-row" data-car-id="' . $offer['AnId'] . '" data-kid="' . $offer['KId'] . '">';
        echo '<td>' . htmlspecialchars($offer['AnId']) . '</td>'; // Angebots-ID
        echo '<td>' . htmlspecialchars($offer['KId']) . '</td>'; // Kunden-ID
        echo '<td>' . htmlspecialchars($offer['Marke']) . '</td>'; // Marke
        echo '<td>' . htmlspecialchars($offer['Modell']) . '</td>'; // Modell
        echo '<td>' . htmlspecialchars($offer['Erstzulassung']) . '</td>'; // Erstzulassung
        echo '<td>' . htmlspecialchars($offer['Kilometerstand']) . '</td>'; // Kilometerstand
        echo '<td>' . htmlspecialchars($offer['Kraftstoffart']) . '</td>'; // Kraftstoffart
        echo '<td>' . htmlspecialchars($offer['Leistung']) . '</td>'; // Leistung
        echo '<td>' . htmlspecialchars($offer['Betrag']) . '</td>'; // Betrag
        echo '<td>' . htmlspecialchars($offer['Ausstattungen']) . '</td>'; // Ausstattungen
        echo '<td>' . htmlspecialchars($offer['Datum']) . '</td>'; // Datum
        echo '</tr>';
    }
    echo '</tbody>';
    echo '</table>';
} else {
    // Nachricht anzeigen, wenn keine Angebote gefunden wurden
    echo '<p>Keine verfügbaren Angebote gefunden.</p>';
}
?>