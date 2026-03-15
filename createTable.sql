// Alexandru Pop

CREATE TABLE Ort(
    OId integer not null primary key AUTOINCREMENT,
    Ortname varchar(255),
    Straße varchar(255),
    PLZ varchar(20)
);

CREATE TABLE Kunde(
    KId integer not null primary key AUTOINCREMENT,
    OId integer,
    Vorname varchar(255),
    Nachname varchar(255),
    Telefonnummer varchar(255),
    Email varchar(255),
    FOREIGN KEY(OId) REFERENCES Ort(OId)
);

CREATE TABLE Vertrag(
    VId integer not null primary key AUTOINCREMENT,
    KId integer,
    AId integer,
    MId integer,
    Betrag integer,
    Datum date,
    Typ varchar(255),
    FOREIGN KEY(KId) REFERENCES Kunde(KId),
    FOREIGN KEY(AId) REFERENCES Auto(AId),
    FOREIGN KEY(MId) REFERENCES Mitarbeiter(MId)
);

CREATE TABLE Auto(
    AId integer not null primary key AUTOINCREMENT,
    Marke varchar(255),
    Modell varchar(255),
    Erstzulassung varchar(255),
    Kilometerstand integer,
    Kraftstoffart varchar(255),
    Leistung integer,
    Betrag integer,
    Ausstattungen varchar(255)
);

CREATE TABLE Mitarbeiter(
    MId integer not null primary key AUTOINCREMENT,
    OId integer,
    Vorname varchar(255),
    Nachname varchar(255),
    'Alter' integer,
    Telefonnummer varchar(255),
    Email varchar(255),
    Bereich varchar(255),
    Gehalt varchar(255),
    Passwort text not null,
    FOREIGN KEY(OId) REFERENCES Ort(OId)
);

CREATE TABLE Angebot(
    AnId integer not null primary key AUTOINCREMENT,
    KId integer,
    Marke varchar(255),
    Modell varchar(255),
    Erstzulassung varchar(255),
    Kilometerstand integer,
    Kraftstoffart varchar(255),
    Leistung integer,
    Betrag integer,
    Ausstattungen varchar(255),
    Datum Date,
    FOREIGN KEY(KId) REFERENCES Kunde(KId)
);


// Daten für Ort
INSERT INTO Ort
    (Ortname, Straße, PLZ) 
VALUES('Lörrach', 'Tumringer Str. 50', '79539');

INSERT INTO Ort
    (Ortname, Straße, PLZ)
VALUES('Basel', 'Basler Str. 31', '4102');

INSERT INTO Ort
    (Ortname, Straße, PLZ)
VALUES('Freiburg', 'Friedrichstr. 12', '79098');

INSERT INTO Ort
    (Ortname, Straße, PLZ)
VALUES('Kandern', 'Zielstr. 10', '79400');

INSERT INTO Ort
    (Ortname, Straße, PLZ)
VALUES('Lörrach', 'Burgstraße 327', '79539');

INSERT INTO Ort
    (Ortname, Straße, PLZ)
VALUES('Lörrach', 'Adlergäßchen 16', '79539');

INSERT INTO Ort
    (Ortname, Straße, PLZ)
VALUES('Lörrach', 'Sägemattstraße', '79541');


// Daten für Kunden
INSERT INTO Kunde
    (OId, Vorname, Nachname, Telefonnummer, Email)
VALUES(3, 'Max', 'Mustermann', '01761234567', 'maxmusterman@g-mail.com');

INSERT INTO Kunde
    (OId, Vorname, Nachname, Telefonnummer, Email)
VALUES(4, 'Marco', 'Polo', '01769876543', 'marcopolo@gmx-mail.com');

INSERT INTO Kunde
    (OId, Vorname, Nachname, Telefonnummer, Email)
VALUES(5, 'Hans', 'Müller', '01761234567', 'hansmuller@gimi-mail.com');


// Daten für Mitarbeiter
INSERT INTO Mitarbeiter
    (OId, Vorname, Nachname, 'Alter', Telefonnummer, Email, Bereich, Gehalt, Passwort)
VALUES(1, 'Peter', 'Schmidt', 35, '015227056342', 'peterschmidt@autohaustb-mail.com', 'KFZ-Mechatroniker', '2700', 'mechaniker123');

INSERT INTO Mitarbeiter
    (OId, Vorname, Nachname, 'Alter', Telefonnummer, Email, Bereich, Gehalt, Passwort)
VALUES(2, 'Anna', 'Schneider', 28, '01769653864', 'annaschneider@autohaustbloerrach-mail.com', 'Verkauf', '3000', 'verkauf123');


// Daten für Auto
INSERT INTO Auto
    (Marke, Modell, Erstzulassung, Kilometerstand, Kraftstoffart, Leistung, Betrag, Ausstattungen)
VALUES('Audi', 'A4', '01-05-2018', 43500, 'Benzin', 150, 21600, 'Ledersitze, Navigationssystem, Klimaanlage, Tempomat, Einparkhilfe, Sitzheizung, Bluetooth, USB-Anschluss, Freisprecheinrichtung, Rückfahrkamera, Regensensor, Notbremsassistent, Verkehrszeichenerkennung, 18-Zoll-Alufelgen');

INSERT INTO Auto
    (Marke, Modell, Erstzulassung, Kilometerstand, Kraftstoffart, Leistung, Betrag, Ausstattungen)
VALUES('BMW', 'X3', '01-06-2019', 33000, 'Diesel', 190, 38900, 'Ledersitze, Navigationssystem, Klimaanlage, Tempomat, Einparkhilfe, Sitzheizung, Bluetooth, 360-Grad-Kamera, Freisprecheinrichtung, Spurhalteassistent, Regensensor, Notbremsassistent, Verkehrszeichenerkennung, 19-Zoll-Alufelgen');


// Daten für Vertrag
INSERT INTO Vertrag
    (KId, AId, MId, Betrag, Datum, Typ)
VALUES(1, 1, 2, 17500, '01-10-2024', 'Kauf');

INSERT INTO Vertrag
    (KId, AId, MId, Betrag, Datum, Typ)
VALUES(2, 2, 2, 34900, '05-10-2024', 'Kauf');

// Daten für Angebot
INSERT INTO Angebot
    (KId, Marke, Modell, Erstzulassung, Kilometerstand, Kraftstoffart, Leistung, Betrag, Ausstattungen, Datum)
VALUES(1, 'Audi', 'A4', '01-05-2018', 43400, 'Benzin', 150, 19000, 'Ledersitze, Navigationssystem, Klimaanlage, Tempomat, Einparkhilfe, Sitzheizung, Bluetooth, USB-Anschluss, Freisprecheinrichtung, Rückfahrkamera, Regensensor, Notbremsassistent, Verkehrszeichenerkennung, 18-Zoll-Alufelgen', '27-09-2024');

INSERT INTO Angebot
    (KId, Marke, Modell, Erstzulassung, Kilometerstand, Kraftstoffart, Leistung, Betrag, Ausstattungen, Datum)
VALUES(2, 'BMW', 'X3', '01-06-2019', 32900, 'Diesel', 190, 36000, 'Ledersitze, Navigationssystem, Klimaanlage, Tempomat, Einparkhilfe, Sitzheizung, Bluetooth, 360-Grad-Kamera, Freisprecheinrichtung, Spurhalteassistent, Regensensor, Notbremsassistent, Verkehrszeichenerkennung, 19-Zoll-Alufelgen', '30-09-2024');
