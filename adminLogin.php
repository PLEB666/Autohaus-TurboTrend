<!-- Alexandru Pop -->
<?php
session_start(); // Startet die PHP-Session, um Sitzungsdaten zu speichern und zu verwenden

// Erstellt eine Verbindung zur SQLite-Datenbank "autohaustb.db"
$pdo = new PDO('sqlite:autohaustb.db');

// Liest die übermittelten Formulardaten (E-Mail und Passwort) aus dem POST-Array aus
// Falls keine Daten übermittelt wurden, werden leere Strings als Standardwerte verwendet
$email = $_POST['email'] ?? '';
$passwort = $_POST['passwort'] ?? '';

// Bereitet eine SQL-Abfrage vor, um einen Mitarbeiter mit der angegebenen E-Mail zu finden
$stmt = $pdo->prepare("SELECT * FROM Mitarbeiter WHERE Email = :email");

// Führt die vorbereitete Abfrage aus und bindet den Wert der E-Mail-Variable
$stmt->execute([':email' => $email]);

// Holt das Ergebnis der Abfrage als assoziatives Array
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Überprüft, ob ein Mitarbeiter gefunden wurde und ob das eingegebene Passwort mit dem in der Datenbank gespeicherten Passwort übereinstimmt
if ($admin && password_verify($passwort, $admin['Passwort'])) {
    // Speichert die Mitarbeiter-ID (Admin-ID) in der Session
    $_SESSION['admin_id'] = $admin['MId'];

    // Leitet den Benutzer zur Verwaltungsseite weiter
    header("Location: verwaltungMenu.php");
    exit(); // Beendet das Skript, um sicherzustellen, dass keine weiteren Ausgaben erfolgen
} else {
    // Gibt eine Fehlermeldung aus und bietet einen Link zurück zur Login-Seite
    echo "Login fehlgeschlagen. <a href='verwaltungLogin.php'>Zurück zum Login</a>";
}
?>
