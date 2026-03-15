<!-- Alexandru Pop -->
<?php
// Verbindung zur SQLite-Datenbank herstellen
$pdo = new PDO('sqlite:autohaustb.db');

// Abrufen aller Mitarbeiter-Passwörter aus der Datenbank
$stmt = $pdo->query("SELECT MId, Passwort FROM Mitarbeiter");
$mitarbeiter = $stmt->fetchAll(PDO::FETCH_ASSOC); // Alle Ergebnisse als assoziatives Array abrufen

// Schleife durch alle Mitarbeiter-Datensätze
foreach ($mitarbeiter as $person) {
    $id = $person['MId']; // Mitarbeiter-ID
    $passwort = $person['Passwort']; // Mitarbeiter-Passwort

    // Überprüfen, ob das Passwort bereits gehasht ist
    if (!password_get_info($passwort)['algo']) { // Wenn kein Hash-Algorithmus gefunden wird
        $gehasht = password_hash($passwort, PASSWORD_DEFAULT); // Passwort mit Standard-Algorithmus hashen

        // Aktualisieren des gehashten Passworts in der Datenbank
        $update = $pdo->prepare("UPDATE Mitarbeiter SET Passwort = :pw WHERE MId = :id");
        $update->execute([':pw' => $gehasht, ':id' => $id]); // Platzhalter mit Werten füllen und ausführen

        // Ausgabe, dass das Passwort gehasht wurde
        echo "Mitarbeiter ID $id: Passwort gehasht.\n";
    } else {
        // Ausgabe, dass das Passwort bereits gehasht ist
        echo "Mitarbeiter ID $id: Passwort ist bereits gehasht.\n";
    }
}
?>
