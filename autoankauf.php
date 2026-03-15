<!-- Alexandru Pop -->
<!DOCTYPE html>
<html lang="de">
<head>
    <!-- Meta-Informationen -->
    <meta charset="UTF-8">
    <title>Autohaus TurboTrend</title>
    <!-- Lokales Stylesheet -->
    <link rel="stylesheet" href="styles.css">
    <!-- Externe FontAwesome-Bibliothek für Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <main>
        <!-- Header-Bereich -->
        <header>
            <div class="headerContent">
                <h1>Autohaus TurboTrend</h1>
                <!-- Menü-Button für die Navigation -->
                <span id="menuButton" style="font-size:35px;cursor:pointer" onclick="openNav()">&#9776; Menu </span>
            </div>
        </header>
        
        <!-- Seiten-Navigation -->
        <div id="mySidenav" class="sidenav">
            <!-- Schließen-Button -->
            <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
            <!-- Navigationslinks -->
            <a href="./autohaustb.html">Home</a>
            <a href="./fahrzeugbestand.php">Fahrzeugbestand</a>
            <a href="./autoankauf.php">Autoankauf</a>
            <a href="./kontakt.html">Kontakt</a>
            <a href="./verwaltungLogin.php">Verwaltung</a>
        </div>
        
        <!-- Hauptinhalt -->
        <section class="ankauf-container">
            <!-- Linke Info-Box -->
            <div class="ankauf-info">
                <h2><i class="fas fa-info-circle"></i> Warum bei uns verkaufen?</h2>
                <ul>
                    <li>Schnelle Bewertung</li>
                    <li>Faire Preise</li>
                    <li>Abwicklung in wenigen Schritten</li>
                </ul>
            </div>

            <!-- Formular für Fahrzeugverkauf -->
            <div class="ankauf-formular">
                <h2>Fahrzeug verkaufen</h2>
                <!-- Formular mit POST-Methode -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">
                    <h3>Fahrzeugdaten</h3>

                    <!-- Eingabefelder für Fahrzeugdaten -->
                    <div class="form-group">
                        <label for="marke">Marke</label>
                        <input type="text" name="marke" id="marke" required>
                    </div>

                    <div class="form-group">
                        <label for="modell">Modell</label>
                        <input type="text" name="modell" id="modell" required>
                    </div>

                    <div class="form-group">
                        <label for="erstzulassung">Erstzulassung</label>
                        <div class="erstzulassung-container">
                            <!-- Dropdown für Monat -->
                            <select id="monat" name="monat" required>
                                <option value="">Monat</option>
                                <option value="01">Januar</option>
                                <option value="02">Februar</option>
                                <option value="03">März</option>
                                <option value="04">April</option>
                                <option value="05">Mai</option>
                                <option value="06">Juni</option>
                                <option value="07">Juli</option>
                                <option value="08">August</option>
                                <option value="09">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Dezember</option>
                            </select>
                            <!-- Eingabefeld für Jahr -->
                            <input type="number" id="jahr" name="jahr" required min="1900" max="<?php echo date('Y'); ?>" placeholder="Jahr" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="kilometer">Kilometerstand</label>
                        <input type="number" name="kilometer" id="kilometer" required>
                    </div>

                    <div class="form-group">
                        <label for="kraftstoff">Kraftstoffart</label>
                        <select name="kraftstoff" id="kraftstoff" required>
                            <option value="">Bitte wählen</option>
                            <option value="Benzin">Benzin</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Elektro">Elektro</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="Leistung">Leistung (in PS)</label>
                        <input type="number" name="leistung" id="leistung" required>
                    </div>

                    <div class="form-group">
                        <label for="ausstattungen">Ausstattungen</label>
                        <input type="text" name="ausstattungen" id="ausstattungen" placeholder="z.B. Leder, Navi, etc." required>
                    </div>

                    <div class="form-group">
                        <label for="preis">Preisvorstellung (€)</label>
                        <input type="number" name="preis" id="preis" required>
                    </div>

                    <h3>Kontaktdaten</h3>

                    <!-- Eingabefelder für Kontaktdaten -->
                    <div class="form-group">
                        <label for="vorname">Vorname</label>
                        <input type="text" name="vorname" id="vorname" required>
                    </div>

                    <div class="form-group">
                        <label for="nachname">Nachname</label>
                        <input type="text" name="nachname" id="nachname" required>
                    </div>

                    <div class="form-group">
                        <label for="telefon">Telefon</label>
                        <input type="tel" name="telefon" id="telefon" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-Mail</label>
                        <input type="email" name="email" id="email" required>
                    </div>

                    <div class="form-group">
                        <label for="Ort">Ort</label>
                        <input type="text" name="Ort" id="Ort" required>
                    </div>

                    <div class="form-group">
                        <label for="PLZ">PLZ</label>
                        <input type="text" name="PLZ" id="PLZ" required pattern="\d{5}">
                    </div>

                    <div class="form-group">
                        <label for="Strasse">Straße</label>
                        <input type="text" name="Strasse" id="Strasse" required>
                    </div>

                    <div class="form-group">
                        <label for="bilder">Bilder hochladen (.jpeg, .jpg, .png, .webp)</label>
                        <input type="file" id="bilder" name="bilder[]" class="form-control" multiple>
                    </div>

                    <!-- Absenden-Button -->
                    <button type="submit" class="submit-btn" name="submit">Absenden</button>
                </form>
            </div>
        </section>

        <!-- PHP-Logik für Datenverarbeitung -->
        <?php
        // Verbindung zur SQLite-Datenbank
        $pdo = new PDO('sqlite:autohaustb.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
            // Fahrzeugdaten aus dem Formular
            $marke = $_POST['marke'];
            $modell = $_POST['modell'];
            $monat = $_POST['monat'];
            $jahr = $_POST['jahr'];
            $datum = DateTime::createFromFormat('Y-m-d', $jahr . '-' . $monat . '-01');
            $erstzulassung = $datum->format('d-m-Y');
            $kilometer = $_POST['kilometer'];
            $kraftstoff = $_POST['kraftstoff'];
            $leistung = $_POST['leistung'];
            $ausstattungen = $_POST['ausstattungen'];
            $preis = $_POST['preis'];

            // Kundendaten aus dem Formular
            $vorname = $_POST['vorname'];
            $nachname = $_POST['nachname'];
            $telefon = $_POST['telefon'];
            $email = $_POST['email'];
            $ort = $_POST['Ort'];
            $plz = $_POST['PLZ'];
            $strasse = $_POST['Strasse'];

            try {
                $pdo->beginTransaction();

                // Überprüfen, ob der Ort existiert
                $stmtOrt = $pdo->prepare("SELECT OId FROM Ort WHERE Ortname = :ort AND Straße = :strasse AND PLZ = :plz");
                $stmtOrt->execute([':ort' => $ort, ':strasse' => $strasse, ':plz' => $plz]);
                $ortId = $stmtOrt->fetchColumn();

                // Ort einfügen, falls nicht vorhanden
                if (!$ortId) {
                    $stmtInsertOrt = $pdo->prepare("INSERT INTO Ort (Ortname, Straße, PLZ) VALUES (:ort, :strasse, :plz)");
                    $stmtInsertOrt->execute([':ort' => $ort, ':strasse' => $strasse, ':plz' => $plz]);
                    $ortId = $pdo->lastInsertId();
                }

                // Überprüfen, ob der Kunde existiert
                $stmtKunde = $pdo->prepare("SELECT KId FROM Kunde WHERE Email = :email");
                $stmtKunde->execute([':email' => $email]);
                $kundeId = $stmtKunde->fetchColumn();

                // Kunde einfügen, falls nicht vorhanden
                if (!$kundeId) {
                    $stmtInsertKunde = $pdo->prepare("INSERT INTO Kunde (OId, Vorname, Nachname, Telefonnummer, Email) 
                                                      VALUES (:oid, :vorname, :nachname, :telefon, :email)");
                    $stmtInsertKunde->execute([
                        ':oid' => $ortId,
                        ':vorname' => $vorname,
                        ':nachname' => $nachname,
                        ':telefon' => $telefon,
                        ':email' => $email
                    ]);
                    $kundeId = $pdo->lastInsertId();
                }

                // Angebot speichern
                $stmtAngebot = $pdo->prepare("INSERT INTO Angebot 
                    (KId, Marke, Modell, Erstzulassung, Kilometerstand, Kraftstoffart, Leistung, Betrag, Ausstattungen, Datum) 
                    VALUES 
                    (:kid, :marke, :modell, :erstzulassung, :km, :kraftstoff, :leistung, :betrag, :ausstattungen, :datum)");
                $stmtAngebot->execute([
                    ':kid' => $kundeId,
                    ':marke' => $marke,
                    ':modell' => $modell,
                    ':erstzulassung' => $erstzulassung,
                    ':km' => $kilometer,
                    ':kraftstoff' => $kraftstoff,
                    ':leistung' => $leistung,
                    ':betrag' => $preis,
                    ':ausstattungen' => $ausstattungen,
                    ':datum' => date('d-m-Y')
                ]);

                $angebotId = $pdo->lastInsertId(); // ID des Angebots abrufen

                // Verzeichnis für Bilder erstellen
                $uploadDir = "uploads/" . $angebotId . "/";
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                // Bilder hochladen
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                $maxSize = 5 * 1024 * 1024; // 5 MB
                foreach ($_FILES['bilder']['tmp_name'] as $index => $tmpName) {
                    $fileType = mime_content_type($tmpName);
                    $fileSize = $_FILES['bilder']['size'][$index];

                    if (!in_array($fileType, $allowedTypes)) {
                        throw new Exception("Dateityp $fileType ist nicht erlaubt.");
                    }

                    if ($fileSize > $maxSize) {
                        throw new Exception("Datei ist größer als 5 MB.");
                    }

                    $originalName = $_FILES['bilder']['name'][$index];
                    $zielPfad = $uploadDir . basename($originalName);

                    if (!move_uploaded_file($tmpName, $zielPfad)) {
                        throw new Exception("Fehler beim Hochladen der Datei: $originalName");
                    }
                }

                $pdo->commit();

                // Erfolgsnachricht
                echo '<div style="background-color: #dff0d8; padding: 15px; border-radius: 5px; max-width: 600px; margin: auto; margin-top: 20px; text-align: center;">
                        <h3>Vielen Dank für Ihr Angebot!</h3>
                        <p>Ihre Daten wurden erfolgreich gespeichert.</p>
                    </div>';
            } catch (Exception $e) {
                $pdo->rollBack();
                // Fehlermeldung
                echo '<div style="background-color: #f2dede; padding: 15px; border-radius: 5px; max-width: 600px; margin: auto; margin-top: 20px; text-align: center; color: red;">
                        <h3>Fehler!</h3>
                        <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    </div>';
            }
        }
        ?>

        <!-- Footer-Bereich -->
        <footer>
            <div class="footerContainer">
                <!-- Soziale Medien -->
                <div class="socialIcons">
                    <a href="https://www.facebook.com/gewerbeschule.loerrach/"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/gewerbeschuleloerrach?igsh=aGQyYnE5aXVxMXMw"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://x.com/GWS_zwitschert"><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://www.youtube.com/@gwslorrach611"><i class="fa-brands fa-youtube"></i></a>
                </div>
                <!-- Footer-Navigation -->
                <div class="footerNav">
                    <ul>
                        <li><a href="./autohaustb.html">Home</a></li>
                        <li><a href="./fahrzeugbestand.php">Fahrzeugbestand</a></li>
                        <li><a href="./autoankauf.php">Autoankauf</a></li>
                        <li><a href="./kontakt.html">Kontakt</a></li>
                        <li><a href="./verwaltungLogin.php">Verwaltung</a></li>
                    </ul>
                </div>
            </div>
            <div class="footerBottom">
                <p>&#169; 2025 Autohaus TurboTrend. All Rights Reserved.</p>
            </div>
        </footer>
    </main>

    <!-- JavaScript für Navigation und Header -->
    <script>
        // Öffnet die Seiten-Navigation
        function openNav() {
          document.getElementById("mySidenav").style.width = "345px";
          document.getElementById("main").style.marginLeft = "380px";
          document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
          document.getElementById("menuButton").style.display = "none";
        }

        // Schließt die Seiten-Navigation
        function closeNav() {
          document.getElementById("mySidenav").style.width = "0";
          document.getElementById("main").style.marginLeft = "0";
          document.body.style.backgroundColor = "white";
          document.getElementById("menuButton").style.display = "block";
        }
        
        // Ändert die Transparenz des Headers beim Scrollen
        window.onscroll = function() {
          let header = document.querySelector("header");
          if (window.scrollY > 50) {
            header.classList.add("scrolled");
          } else {
            header.classList.remove("scrolled");
          }
        };
    </script>
</body>
</html>