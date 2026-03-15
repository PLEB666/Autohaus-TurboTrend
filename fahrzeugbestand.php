<!-- Alexandru Pop -->
<?php
// Versuch, eine Verbindung zur SQLite-Datenbank herzustellen
try {
    $pdo = new PDO('sqlite:autohaustb.db'); // Verbindung zur SQLite-Datenbank
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Fehlerbehandlung aktivieren

    // SQL-Abfrage, um alle Autos anzuzeigen, außer denen mit Vertragstyp "Verkauf"
    $stmt = $pdo->prepare('
        SELECT Auto.*
        FROM Auto
        LEFT JOIN Vertrag ON Auto.AId = Vertrag.AId AND Vertrag.Typ = "Verkauf"
        WHERE Vertrag.AId IS NULL
    ');
    $stmt->execute(); // Abfrage ausführen
    $autos = $stmt->fetchAll(PDO::FETCH_ASSOC); // Ergebnisse als assoziatives Array abrufen
} catch (PDOException $e) {
    // Fehlerbehandlung bei Verbindungsproblemen
    echo "Verbindungsfehler: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">

<head>
  <meta charset="utf-8" />
  <title>Autohaus TurboTrend</title>
  <!-- Einbindung von CSS-Dateien -->
  <link rel="stylesheet" href="./styles.css" type="text/css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
  <header>
    <div class="headerContent">
      <h1>Autohaus TurboTrend</h1>
      <!-- Menü-Button für die Navigation -->
      <span id="menuButton" style="font-size:35px;cursor:pointer" onclick="openNav()">&#9776; Menu </span>
    </div>
  </header>
  
  <!-- Seiten-Navigation -->
  <div id="mySidenav" class="sidenav">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <a href="./autohaustb.html">Home</a>
    <a href="./fahrzeugbestand.php">Fahrzeugbestand</a>
    <a href="./autoankauf.php">Autoankauf</a>
    <a href="./kontakt.html">Kontakt</a>
    <a href="./verwaltungLogin.php">Verwaltung</a>
  </div>

  <!-- Hauptinhalt -->
  <div id="main">
    <div class="fahrzeugbestand-container">
      <h1 class="fahrzeugbestand-heading">Verfügbare Fahrzeuge</h1>
      <div class="fahrzeugbestand-list">
        <?php foreach ($autos as $row): ?>
        <div class="fahrzeugbestand-card">
          <?php
          // Verzeichnis für Fahrzeugbilder basierend auf der Fahrzeug-ID
          $imageDir = "uploads/" . $row['AId'] . "/";
          $images = [];

          // Überprüfen, ob das Verzeichnis existiert und Bilder enthält
          if (is_dir($imageDir)) {
            $files = scandir($imageDir); // Dateien im Verzeichnis abrufen
            foreach ($files as $file) {
              $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); // Dateierweiterung prüfen
              if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $images[] = $imageDir . $file; // Bild zur Liste hinzufügen
              }
            }
          }
          ?>

          <!-- Bild-Slider für das Fahrzeug -->
          <div class="fahrzeugbestand-images" id="slider-<?= $row['AId'] ?>">
            <?php if (count($images) > 0): ?>
              <!-- Navigationstasten für den Slider -->
              <button class="image-btn prev-btn" onclick="changeImage(<?= $row['AId'] ?>, -1)">&#10094;</button>
              <img id="image-<?= $row['AId'] ?>" src="<?= $images[0] ?>" class="fahrzeugbestand-img" alt="Fahrzeugbild" onclick="openLightbox('<?= $images[0] ?>', <?= json_encode($images) ?>)">
              <button class="image-btn next-btn" onclick="changeImage(<?= $row['AId'] ?>, 1)">&#10095;</button>
              <script>
                // Speichern der Bilddaten für den Slider
                window.imageData = window.imageData || {};
                imageData[<?= $row['AId'] ?>] = {
                  images: <?= json_encode($images) ?>,
                  index: 0
                };
              </script>
            <?php else: ?>
              <!-- Nachricht, wenn keine Bilder verfügbar sind -->
              <p class='fahrzeugbestand-noimage'>Keine Bilder verfügbar</p>
            <?php endif; ?>
          </div>

          <!-- Fahrzeugdetails -->
          <div class="fahrzeugbestand-details">
            <h2><?= htmlspecialchars($row['Marke'] . ' ' . $row['Modell']) ?></h2>
            <p><strong>Erstzulassung:</strong> <?= $row['Erstzulassung'] ?></p>
            <p><strong>Kilometerstand:</strong> <?= $row['Kilometerstand'] ?> km</p>
            <p><strong>Kraftstoffart:</strong> <?= $row['Kraftstoffart'] ?></p>
            <p><strong>Leistung:</strong> <?= $row['Leistung'] ?> PS</p>
            <p><strong>Ausstattungen:</strong> <?= nl2br(htmlspecialchars($row['Ausstattungen'])) ?></p>
            <p><strong>Preis:</strong> <?= number_format($row['Betrag'], 2, ',', '.') ?> €</p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  
  <!-- Footer -->
  <footer>
    <div class="footerContainer">
      <div class="socialIcons">
        <!-- Social Media Links -->
        <a href="https://www.facebook.com/gewerbeschule.loerrach/"><i class="fa-brands fa-facebook"></i></a>
        <a href="https://www.instagram.com/gewerbeschuleloerrach?igsh=aGQyYnE5aXVxMXMw"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://x.com/GWS_zwitschert"><i class="fa-brands fa-twitter"></i></a>
        <a href="https://www.youtube.com/@gwslorrach611"><i class="fa-brands fa-youtube"></i></a>
      </div>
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
  
</body>
</html>

<script>
  // Öffnet die Seiten-Navigation
  function openNav() {
    document.getElementById("mySidenav").style.width = "345px";
    document.getElementById("main").style.marginLeft = "350px";
    document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
    document.getElementById("menuButton").style.display = "none"; // Versteckt den Menü-Button
  }

  // Schließt die Seiten-Navigation
  function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    document.getElementById("main").style.marginLeft = "0";
    document.body.style.backgroundColor = "white";
    document.getElementById("menuButton").style.display = "block"; // Zeigt den Menü-Button
  }
  
  // Ändert die Transparenz des Headers beim Scrollen
  window.onscroll = function() {
    let header = document.querySelector("header");
    if (window.scrollY > 50) { // Nach 50px Scrollen wird die Klasse 'scrolled' hinzugefügt
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  };

  // Funktion zum Wechseln der Bilder im Slider
  function changeImage(aid, direction) {
    const data = window.imageData[aid];
    if (!data || data.images.length === 0) return;

    data.index = (data.index + direction + data.images.length) % data.images.length;
    const imgTag = document.getElementById("image-" + aid);
    imgTag.src = data.images[data.index];
  }
</script>