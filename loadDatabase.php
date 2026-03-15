<!-- Alexandru Pop -->
<?php
// Erstellt eine neue PDO-Instanz, um eine Verbindung zur SQLite-Datenbank herzustellen
$pdo = new PDO('sqlite:autohaustb.db');

// Holt den Wert des 'db'-Parameters aus der URL (GET-Anfrage) oder setzt ihn auf einen leeren String, falls nicht vorhanden
$db = $_GET['db'] ?? '';

// Überprüft, ob der angegebene Datenbankname in der Liste der erlaubten Tabellen enthalten ist
if (!in_array($db, ['auto', 'vertrag', 'angebot', 'kunde', 'ort'])) {
    // Gibt eine Fehlermeldung aus und beendet das Skript, wenn der Datenbankname ungültig ist
    echo '<p>Ungültige Datenbank ausgewählt.</p>';
    exit();
}

// Erstellt eine SQL-Abfrage, um alle Daten aus der angegebenen Tabelle abzurufen
$query = "SELECT * FROM " . $db;
// Führt die Abfrage aus und speichert das Ergebnis in $stmt
$stmt = $pdo->query($query);
// Holt alle Ergebnisse als assoziatives Array
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Überprüft, ob die Abfrage keine Daten zurückgegeben hat
if (empty($data)) {
    // Gibt eine Fehlermeldung aus und beendet das Skript, wenn keine Daten gefunden wurden
    echo '<p>Keine Daten gefunden.</p>';
    exit();
}

// Gibt den Namen der Tabelle als Überschrift aus, wobei der erste Buchstabe großgeschrieben wird
echo '<h2>' . ucfirst($db) . ' Daten</h2>'; // Erster Buchstabe groß
// Beginnt die HTML-Tabelle
echo '<table>';
// Erstellt die Tabellenüberschrift mit den Spaltennamen
echo '<tr>';
foreach (array_keys($data[0]) as $column) {
    // Verwendet htmlspecialchars, um potenziell schädlichen Code in den Spaltennamen zu entschärfen
    echo '<th>' . htmlspecialchars($column) . '</th>';
}
echo '</tr>';

// Fügt die Datenzeilen in die Tabelle ein
foreach ($data as $row) {
    echo '<tr>';
    foreach ($row as $value) {
        // Verwendet htmlspecialchars, um potenziell schädlichen Code in den Werten zu entschärfen
        echo '<td>' . htmlspecialchars($value) . '</td>';
    }
    echo '</tr>';
}
// Schließt die Tabelle
echo '</table>';
?>