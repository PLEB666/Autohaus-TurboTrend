<!-- Alexandru Pop -->
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8"> <!-- Zeichensatz auf UTF-8 gesetzt -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsives Design -->
    <title>Admin Login</title> <!-- Titel der Seite -->
    <link rel="stylesheet" href="styles.css"> <!-- Verknüpfung mit der CSS-Datei -->
</head>
<?php
session_start(); // Startet die Session, um Sitzungsdaten zu verwenden

// Überprüfen, ob der Benutzer eingeloggt ist
if (isset($_SESSION['admin_id'])) { 
    // Weiterleitung zur Admin-Seite, wenn der Benutzer bereits eingeloggt ist
    header("Location: verwaltungMenu.php"); 
    exit(); // Beendet das Skript, um sicherzustellen, dass kein weiterer Code ausgeführt wird
}
?>
<body class="login-page"> <!-- Klasse für Styling der Login-Seite -->
    <div class="login-container"> <!-- Container für das Login-Formular -->
        <form action="adminLogin.php" method="POST" class="login-form"> <!-- Formular für den Login -->
            <h2>Admin Login</h2> <!-- Überschrift des Formulars -->
            <div class="input-group"> <!-- Gruppe für die E-Mail-Eingabe -->
                <label for="email">E-Mail</label> <!-- Beschriftung für das E-Mail-Feld -->
                <input type="email" id="email" name="email" required> <!-- Eingabefeld für die E-Mail -->
            </div>
            <div class="input-group"> <!-- Gruppe für die Passwort-Eingabe -->
                <label for="passwort">Passwort</label> <!-- Beschriftung für das Passwort-Feld -->
                <input type="password" id="passwort" name="passwort" required> <!-- Eingabefeld für das Passwort -->
            </div>
            <button type="submit">Login</button> <!-- Login-Button -->
        </form>
    </div>
</body>
</html>
