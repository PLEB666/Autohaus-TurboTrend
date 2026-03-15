<!-- Alexandru Pop -->
<?php
session_start(); // Startet die Session, um auf Session-Variablen zuzugreifen
require('fpdf/fpdf.php'); // Lädt die FPDF-Bibliothek für die PDF-Erstellung
$pdo = new PDO('sqlite:autohaustb.db'); // Verbindet sich mit der SQLite-Datenbank

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Überprüft, ob das Formular per POST gesendet wurde
    $customerId = $_POST['customer-id'] ?? null; // Kunden-ID aus dem Formular (optional)
    $carId = $_POST['car-id']; // Fahrzeug-ID aus dem Formular
    $amount = $_POST['amount']; // Betrag aus dem Formular

    // Verkäufer-Daten (statisch definiert)
    $sellerName = "Autohaus TurboTrend";
    $sellerStreet = "Gretherstraße 50";
    $sellerCity = "Lörrach";
    $sellerZip = "79539";

    // Mitarbeiter-ID aus der Session holen
    $adminId = $_SESSION['admin_id'] ?? null;

    if (!$adminId) { // Überprüft, ob ein Mitarbeiter eingeloggt ist
        echo "<p>Fehler: Kein Mitarbeiter eingeloggt.</p>";
        exit;
    }

    // Prüft, ob die Kunden-ID existiert
    $stmt = $pdo->prepare("
        SELECT Kunde.Vorname, Kunde.Nachname, Kunde.Telefonnummer, Kunde.Email, 
               Ort.Straße AS street, Ort.PLZ AS zip, Ort.Ortname AS city
        FROM Kunde 
        JOIN Ort ON Kunde.OId = Ort.OId 
        WHERE Kunde.KId = ?
    ");
    $stmt->execute([$customerId]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$customer) { // Gibt einen Fehler aus, wenn die Kunden-ID nicht existiert
        echo "<p>Fehler: Die eingegebene Kunden-ID existiert nicht.</p>";
        exit;
    }

    // Kundendaten aus der Datenbank setzen
    $firstname = $customer['Vorname'];
    $lastname = $customer['Nachname'];
    $phone = $customer['Telefonnummer'];
    $email = $customer['Email'];
    $street = $customer['street'];
    $zip = $customer['zip'];
    $city = $customer['city'];

    // Prüft, ob das Angebot existiert und keinem Vertrag zugeordnet ist
    $stmt = $pdo->prepare("
        SELECT * FROM Angebot 
        WHERE AnId = ? AND AnId NOT IN (SELECT AId FROM Vertrag)
    ");
    $stmt->execute([$carId]);
    $offer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$offer) { // Gibt einen Fehler aus, wenn das Angebot nicht existiert oder bereits zugeordnet ist
        echo "<p>Fehler: Das ausgewählte Angebot existiert nicht oder ist bereits einem Vertrag zugeordnet.</p>";
        exit;
    }

    // Auto aus Angebot in die Auto-Datenbank kopieren
    $stmt = $pdo->prepare("
        INSERT INTO Auto (Marke, Modell, Erstzulassung, Kilometerstand, Kraftstoffart, Leistung, Betrag, Ausstattungen)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $offer['Marke'],
        $offer['Modell'],
        $offer['Erstzulassung'],
        $offer['Kilometerstand'],
        $offer['Kraftstoffart'],
        $offer['Leistung'],
        $offer['Betrag'],
        $offer['Ausstattungen']
    ]);

    // Neue Auto-ID abrufen
    $newCarId = $pdo->lastInsertId();

    // Vertrag erstellen
    $date = date('d-m-Y'); // Aktuelles Datum im Format Tag-Monat-Jahr
    $type = 'Kauf'; // Vertragstyp

    $stmt = $pdo->prepare("INSERT INTO Vertrag (KId, AId, MId, Betrag, Datum, Typ) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$customerId, $newCarId, $adminId, $amount, $date, $type]);
    $contractId = $pdo->lastInsertId(); // ID des neu erstellten Vertrags

    // Erstzulassung im Format Monat/Jahr
    $originalDate = $offer['Erstzulassung'];
    $formattedDate = DateTime::createFromFormat('d-m-Y', $originalDate);
    $erstzulassung = $formattedDate ? $formattedDate->format('m/Y') : 'Unbekannt';

    // PDF erstellen
    $pdf = new FPDF();
    $pdf->AddPage(); // Fügt eine neue Seite hinzu
    $pdf->SetFont('Arial', 'B', 16); // Setzt die Schriftart und -größe

    // Titel
    $pdf->Cell(0, 10, 'Kaufvertrag', 0, 1, 'C'); // Fügt den Titel hinzu
    $pdf->Ln(10); // Fügt eine Leerzeile ein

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
    $pdf->Cell(0, 10, "Marke: {$offer['Marke']}", 0, 1);
    $pdf->Cell(0, 10, "Modell: {$offer['Modell']}", 0, 1);
    $pdf->Cell(0, 10, "Erstzulassung: $erstzulassung", 0, 1);
    $pdf->Cell(0, 10, "Kilometerstand: {$offer['Kilometerstand']} km", 0, 1);
    $pdf->Cell(0, 10, "Leistung: {$offer['Leistung']} PS", 0, 1);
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

    // PDF speichern
    $directory = __DIR__ . '/Verträge'; // Ordner "Verträge" im aktuellen Verzeichnis
    if (!is_dir($directory)) { // Erstellt den Ordner, falls er nicht existiert
        mkdir($directory, 0777, true);
    }
    $fileName = "$directory/Kaufvertrag_$contractId.pdf"; // Dateiname des PDFs
    $pdf->Output('F', $fileName); // Speichert das PDF

    // Vertrag anzeigen
    echo "<p>Kaufvertrag wurde erfolgreich erstellt. <a href='Verträge/Kaufvertrag_$contractId.pdf' target='_blank'>PDF herunterladen</a></p>";
}
?>