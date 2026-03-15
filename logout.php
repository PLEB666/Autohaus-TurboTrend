<?php
// Alexandru Pop

// Startet die Sitzung, um auf Sitzungsdaten zugreifen zu können
session_start();

// Beendet die aktuelle Sitzung und löscht alle Sitzungsdaten
session_destroy(); // Beendet die Sitzung

// Leitet den Benutzer zur Login-Seite weiter
header("Location: verwaltungLogin.php"); // Weiterleitung zur Login-Seite

// Beendet die Ausführung des Skripts, um sicherzustellen, dass keine weiteren Anweisungen ausgeführt werden
exit();
?>