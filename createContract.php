<!-- Alexandru Pop -->
<?php
session_start(); // Startet die Session, um Sitzungsdaten zu verwenden
require('fpdf/fpdf.php'); // Bindet die FPDF-Bibliothek ein, um PDF-Dokumente zu erstellen
$pdo = new PDO('sqlite:autohaustb.db'); // Erstellt eine Verbindung zur SQLite-Datenbank

// Prüfen, ob es sich um eine Fetch-Anfrage handelt
if (isset($_GET['action']) && $_GET['action'] === 'fetchAvailableCars') {
    // SQL-Abfrage, um verfügbare Autos zu ermitteln (Autos ohne zugehörigen Vertrag)
    $stmt = $pdo->prepare("
        SELECT 
            Auto.AId, 
            Auto.Marke, 
            Auto.Modell, 
            Auto.Erstzulassung, 
            Auto.Kilometerstand, 
            Auto.Kraftstoffart, 
            Auto.Leistung, 
            Auto.Betrag, 
            Auto.Ausstattungen
        FROM 
            Auto
        LEFT JOIN 
            Vertrag
        ON 
            Auto.AId = Vertrag.AId AND Vertrag.Typ = 'Verkauf'
        WHERE 
            Vertrag.AId IS NULL
    ");
    $stmt->execute(); // Führt die Abfrage aus
    $availableCars = $stmt->fetchAll(PDO::FETCH_ASSOC); // Holt die Ergebnisse als assoziatives Array

    // Gibt die Ergebnisse als JSON zurück
    header('Content-Type: application/json');
    echo json_encode($availableCars);
    exit; // Beendet das Skript
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Holt die Kundendaten aus dem POST-Request
    $customerId = $_POST['customer-id'] ?? null; // Kunden-ID
    $firstname = $_POST['customer-firstname'] ?? null; // Vorname
    $lastname = $_POST['customer-lastname'] ?? null; // Nachname
    $phone = $_POST['customer-phone'] ?? null; // Telefonnummer
    $email = $_POST['customer-email'] ?? null; // E-Mail-Adresse
    $street = $_POST['customer-street'] ?? null; // Straße
    $zip = $_POST['customer-zip'] ?? null; // Postleitzahl
    $city = $_POST['customer-city'] ?? null; // Stadt
    $carId = $_POST['car-id']; // Auto-ID
    $amount = $_POST['amount']; // Betrag

    // Verkäufer-Daten (statisch definiert)
    $sellerName = "Autohaus TurboTrend";
    $sellerStreet = "Gretherstraße 50";
    $sellerCity = "Lörrach";
    $sellerZip = "79539";

    // Holt die Mitarbeiter-ID aus der Session
    $adminId = $_SESSION['admin_id'] ?? null;

    if (!$adminId) {
        // Gibt eine Fehlermeldung aus, wenn kein Mitarbeiter eingeloggt ist
        echo "<p>Fehler: Kein Mitarbeiter eingeloggt.</p>";
        exit;
    }

    if ($customerId) {
        // Prüft, ob die Kunden-ID existiert, und holt die Adressdaten
        $stmt = $pdo->prepare("
            SELECT Kunde.Vorname, Kunde.Nachname, Kunde.Telefonnummer, Kunde.Email, 
                   Ort.Straße AS street, Ort.PLZ AS zip, Ort.Ortname AS city
            FROM Kunde 
            JOIN Ort ON Kunde.OId = Ort.OId 
            WHERE Kunde.KId = ?
        ");
        $stmt->execute([$customerId]); // Führt die Abfrage mit der Kunden-ID aus
        $customer = $stmt->fetch(PDO::FETCH_ASSOC); // Holt die Kundendaten

        if (!$customer) {
            // Gibt eine Fehlermeldung aus, wenn die Kunden-ID nicht existiert
            echo "<p>Fehler: Die eingegebene KId existiert nicht.</p>";
            exit;
        }

        // Setzt die Kundendaten aus der Datenbank
        $firstname = $customer['Vorname'];
        $lastname = $customer['Nachname'];
        $phone = $customer['Telefonnummer'];
        $email = $customer['Email'];
        $street = $customer['street'];
        $zip = $customer['zip'];
        $city = $customer['city'];
    } else {
        // Prüft, ob der Kunde existiert, und holt die Adressdaten
        $stmt = $pdo->prepare("
            SELECT Kunde.Vorname, Kunde.Nachname, Kunde.Telefonnummer, Kunde.Email, 
                   Ort.Straße AS street, Ort.PLZ AS zip, Ort.Ortname AS city
            FROM Kunde 
            JOIN Ort ON Kunde.OId = Ort.OId 
            WHERE Kunde.Vorname = ? AND Kunde.Nachname = ? AND Kunde.Telefonnummer = ? AND Kunde.Email = ?
        ");
        $stmt->execute([$firstname, $lastname, $phone, $email]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$customer) {
            // Erstellt einen neuen Kunden, wenn er nicht existiert
            $stmt = $pdo->prepare("INSERT INTO Ort (Straße, PLZ, Ortname) VALUES (?, ?, ?)");
            $stmt->execute([$street, $zip, $city]);
            $oId = $pdo->lastInsertId(); // Holt die ID des neuen Ortes

            $stmt = $pdo->prepare("INSERT INTO Kunde (Vorname, Nachname, Telefonnummer, Email, OId) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$firstname, $lastname, $phone, $email, $oId]);
            $customerId = $pdo->lastInsertId(); // Holt die ID des neuen Kunden
        } else {
            $customerId = $customer['KId'];

            // Setzt die Kundendaten aus der Datenbank
            $firstname = $customer['Vorname'];
            $lastname = $customer['Nachname'];
            $phone = $customer['Telefonnummer'];
            $email = $customer['Email'];
            $street = $customer['street'];
            $zip = $customer['zip'];
            $city = $customer['city'];
        }
    }

    // Prüft, ob das Auto existiert
    $stmt = $pdo->prepare("SELECT * FROM Auto WHERE AId = ?");
    $stmt->execute([$carId]);
    $car = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$car) {
        // Gibt eine Fehlermeldung aus, wenn das Auto nicht existiert
        echo "<p>Fehler: Das ausgewählte Auto existiert nicht.</p>";
        exit;
    }

    // Erstellt einen neuen Vertrag
    $date = date('d-m-Y'); // Aktuelles Datum
    $type = 'Verkauf'; // Vertragstyp

    $stmt = $pdo->prepare("INSERT INTO Vertrag (KId, AId, MId, Betrag, Datum, Typ) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$customerId, $carId, $adminId, $amount, $date, $type]);
    $contractId = $pdo->lastInsertId(); // Holt die ID des neuen Vertrags

    // Formatiert das Datum der Erstzulassung
    $originalDate = $car['Erstzulassung'];
    $formattedDate = DateTime::createFromFormat('d-m-Y', $originalDate);
    $erstzulassung = $formattedDate ? $formattedDate->format('m/Y') : 'Unbekannt';

    // Erstellt ein PDF-Dokument
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);

    // Titel
    $pdf->Cell(0, 10, 'Kaufvertrag', 0, 1, 'C');
    $pdf->Ln(10);

    // Verkäufer
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, utf8_decode('Verkäufer:'), 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, "Name: $sellerName", 0, 1);
    $pdf->Cell(0, 10, utf8_decode("Straße: $sellerStreet"), 0, 1);
    $pdf->Cell(0, 10, utf8_decode("PLZ / Ort: $sellerZip $sellerCity"), 0, 1);
    $pdf->Ln(10);

    // Käufer
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, utf8_decode('Käufer:'), 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8_decode("Name: $firstname $lastname"), 0, 1);
    $pdf->Cell(0, 10, utf8_decode("Straße: $street"), 0, 1);
    $pdf->Cell(0, 10, utf8_decode("PLZ / Ort: $zip $city"), 0, 1);
    $pdf->Cell(0, 10, utf8_decode("Telefonnummer: $phone"), 0, 1);
    $pdf->Cell(0, 10, utf8_decode("Email: $email"), 0, 1);
    $pdf->Ln(10);

    // Fahrzeug
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, 'Fahrzeug:', 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, "Marke: {$car['Marke']}", 0, 1);
    $pdf->Cell(0, 10, "Modell: {$car['Modell']}", 0, 1);
    $pdf->Cell(0, 10, "Erstzulassung: $erstzulassung", 0, 1);
    $pdf->Cell(0, 10, "Kilometerstand: {$car['Kilometerstand']} km", 0, 1);
    $pdf->Cell(0, 10, "Leistung: {$car['Leistung']} PS", 0, 1);
    $pdf->Ln(10);

    // Vertragsdetails
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, utf8_decode('Vertragsdetails:'), 0, 1);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, utf8_decode("Betrag: $amount ") . chr(128), 0, 1);
    $pdf->Cell(0, 10, utf8_decode("Datum: $date"), 0, 1);

    // Unterschriften
    $pdf->Ln(20);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, '__________________________', 0, 1, 'L');
    $pdf->Cell(0, 10, utf8_decode('Autohaus TurboTrend'), 0, 1, 'L');
    $pdf->Ln(10);
    $pdf->Cell(0, 10, '__________________________', 0, 1, 'L');
    $pdf->Cell(0, 10, utf8_decode('Kunde'), 0, 1, 'L');

    // Speichert das PDF-Dokument
    $directory = __DIR__ . '/Verträge'; // Ordner "Verträge" im aktuellen Verzeichnis
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true); // Erstellt den Ordner, falls er nicht existiert
    }
    $fileName = "$directory/Verkaufvertrag_$contractId.pdf";
    $pdf->Output('F', $fileName); // Speichert das PDF

    // Zeigt einen Link zum Herunterladen des Vertrags an
    echo "<p>Vertrag wurde erfolgreich erstellt. <a href='Verträge/Verkaufvertrag_$contractId.pdf' target='_blank'>PDF herunterladen</a></p>";
}
?>