# Kursverwaltungssystem – Diakonie am Campus
## Über das Projekt

Dieses Projekt ist ein webbasiertes **Kursverwaltungssystem** für interne Schulungen der *Diakonie am Campus*. Es digitalisiert und vereinfacht die gesamte Organisation von der Kursplanung bis zur Teilnahmebestätigung. 

Das System ist in **drei Benutzerrollen** mit unterschiedlichen Berechtigungen unterteilt:

* **Admin:** Hat Vollzugriff auf das System und verwaltet Benutzer, Firmen, Schulungsorte sowie alle Kurse und Termine.
* **Trainer:** Sieht ausschließlich die ihm zugewiesenen Kurse samt dazugehöriger Sessions (Termine) und kann die Anwesenheit bzw. Teilnahme der Mitarbeitenden bestätigen.
* **Employee (Mitarbeitende):** Sieht alle verfügbaren Schulungen und kann sich selbstständig für einzelne Kurs-Sessions an- und abmelden.



## Voraussetzungen & Installation 

Um das Projekt lokal auf deinem Rechner zu starten, müssen folgende Programme installiert sein:

* **XAMPP** (für den lokalen Apache-Server und die MySQL/MariaDB-Datenbank)
* **PHP** (Version **8.5.13** oder kompatibel – darauf achten, dass die richtige Version in den Windows-Umgebungsvariablen hinterlegt ist!)
* **Composer** (PHP-Paketmanager zum Nachladen der Symfony-Komponenten)
* **Git** (zum Klonen des Projekts)

### Verwendete Komponenten

Das Projekt verwendet kein komplettes Framework, sondern setzt geziehlt auf einzelne **Symfony-Komponenten**. Die Komponenten können leicht über Composer installiert werden über das Terminal.

* **`symfony/http-foundation` (v7.4):** Verwaltet HTTP-Requests (GET/POST-Daten, Sessions für den Login) und Responses objektorientiert.
* **`symfony/routing` (v7.4):** Steuert die URL-Struktur und leitet Anfragen an die zuständigen Controller weiter.
* **`twig/twig`:** Template-Engine für die saubere Trennung von PHP-Logik und HTML-Oberfläche.
* **`symfony/mailer` (v8.1):** Zuständig für den E-Mail-Versand (z. B. Anmeldebestätigungen oder Benachrichtigungen).
* **`symfony/config` & `symfony/yaml` (v7.4):** Laden und Verarbeiten der Konfigurations- und Routen-Dateien im YAML-Format.

* **Composer PSR-4 Autoloading (Namespaces):** Eigene PHP-Klassen (z. B. Controller, Models, Services) werden nicht mehr per `require`/`include` eingebunden, sondern über strukturierte **Namespaces** (z. B. `App\...`) automatisch von Composer geladen.

### Schritt-für-Schritt-Anleitung

1. **XAMPP starten:**
   Öffne das XAMPP Control Panel und starte die Module **Apache** und **MySQL**.

2. **Projekt in den XAMPP-Ordner klonen:**
   Öffne ein Terminal (z. B. in VS Code) im Verzeichnis `C:\xampp\htdocs` und klone das Projekt:
   ```bash
   git clone https://github.com/hulyya/course_management.git kursverwaltung
   cd kursverwaltung
   ```

3. **Abhängigkeiten über Composer installieren:**
   Lade alle benötigten Symfony-Komponenten und Twig herunter (erstellt den `vendor/`-Ordner):
   ```bash
   composer install
   ```

4. **Datenbank in phpMyAdmin importieren:**
   * Öffne im Browser **phpMyAdmin** unter `http://localhost/phpmyadmin`.
   * Erstelle links über **Neu** eine leere Datenbank mit dem Namen `[DEIN-DATENBANKNAME]` (Kollation: `utf8mb4_unicode_ci`).
   * Wähle die neue Datenbank aus, klicke oben auf **Importieren** und lade die Datei `database/[DEINE-DATEI].sql` hoch.

5. **Konfiguration anlegen (Datenbank & Mailer):**
   * Kopiere die Beispiel-Konfigurationsdateien im Ordner `config/`:
     * `config/database.yaml.example` -> `config/database.yaml`
     * `config/mail.yaml.example` -> `config/mail.yaml`

   * Öffne **`config/database.yaml`** und trage die lokalen XAMPP-Datenbankdaten ein (Standard bei XAMPP: Host `localhost`, Datenbank `course_management`, User `root`, Passwort leer).
   * Öffne **`config/mail.yaml`** und hinterlege unter `app.base_url` deine lokale Projekt-URL (z. B. `http://localhost/course_management/public/index.php`) sowie unter `mailer` deinen SMTP-Zugang (oder ein lokales Test-Tool wie *Mailtrap*).

6. **Anwendung im Browser öffnen:**
   Rufe das Projekt über deinen lokalen Apache-Server auf:
   `http://localhost/kursverwaltung/public` *(oder deinen entsprechenden Start-Pfad)*

7. **Login:**
   Lege dir in der Datenbank Test-Profile mit einem gehashten Passwort an und logge dich anschließend ein.


## Projektstruktur

Damit du dich schneller zurechtfindest, hier ein Aufbau der Projekt-Ordnerstruktur. 

```text

├──config/                  # Konfigurationsdateien (z. B. Routen und Datenbank-Einstellungen)
├──database/                # SQL-Dump zum Importieren in phpMyAdmin
├── public/
│   ├── assets/
│   │   ├── css/            # Eigene Stylesheets
│   │   └── js/             # Eigenes JavaScript
│   └── index.php           # Einstiegspunkt der Anwendung
├── src/
│   ├──app/
│   │   ├── controller/     # Steuert die Seitenlogik & verarbeitet Requests 
│   │   ├── core/           # Technisches Grundgerüst (z.B.Datenbankverbindung, Router-Setup)
│   │   ├── model/          # Daten-Objekte 
│   │   ├── repository/     # Datenbank-Abfragen
│   │   ├── service/        # Ausgelagerte Logik (z. B. Mailversand, Zertifikate) 
│   │   └── view/           # Ausgabe der Twig-Dateien
│   ├──templates/           # Twig-Ansichten
│   ├──vendor/              # Von Composer installierte Bibliotheken (nicht manuell bearbeiten!)
│   ├──composer.json        # Definiert Abhängigkeiten & PSR-4 Autoloading

```
### Wichtige Regeln für Namespaces (PSR-4)
* **Ordner = Namespace:** Jede Datei im Ordner `src/` muss exakt den Namespace tragen, der ihrem Unterordner entspricht (z. B. `src/controller/KursController.php` -> `namespace app\controller;`).
* **Dateiname = Klassenname:** Die Datei muss genauso heißen wie die Klasse darin.
* **Autoloader aktualisieren:** Falls eine neu erstellte Klasse nicht erkannt wird (`Class not found`), einmal `composer dump-autoload` im Terminal ausführen.