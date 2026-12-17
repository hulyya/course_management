# Kursverwaltungssystem 


![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css&logoColor=white)
![Twig](https://img.shields.io/badge/Twig-Templates-8BC34A?logo=twig&logoColor=white)

![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony_Components-000000?logo=symfony&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-885630?logo=composer&logoColor=white)

![Git](https://img.shields.io/badge/Git-F05032?logo=git&logoColor=white)
![GitHub](https://img.shields.io/badge/GitHub-181717?logo=github&logoColor=white)



## Inhaltsverzeichnis

- [Über das Projekt](#über-das-projekt)
- [Voraussetzungen & Installation](#voraussetzungen--installation)
- [Projektstruktur](#projektstruktur)
- [Architektur](#architektur)
- [OOP](#oop)
- [Funktionen](#funktionen)   
- [Weiterentwicklung](#weiterentwicklung)

## Über das Projekt


Dieses Projekt ist ein webbasiertes **Kursverwaltungssystem** für interne Schulungen der *Diakonie am Campus*. Es digitalisiert und vereinfacht die gesamte Organisation von der Kursplanung bis zur Teilnahmebestätigung. 

Das System ist in **drei Benutzerrollen** mit unterschiedlichen Berechtigungen unterteilt:

* **Admin:** Hat Vollzugriff auf das System und verwaltet Benutzer, Firmen, Schulungsorte sowie alle Kurse und Termine.
* **Trainer:** Sieht ausschließlich die ihm zugewiesenen Kurse samt dazugehöriger Termine und kann die Teilnahme der Mitarbeitenden bestätigen.
* **Employee:** Sieht alle verfügbaren Schulungen und kann sich selbstständig für einzelne Kurs-Sessions an- und abmelden.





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
   git clone https://github.com/hulyya/course_management.git course_managment
   cd course_managment
   ```

3. **Abhängigkeiten über Composer installieren:**
   Lade alle benötigten Symfony-Komponenten und Twig herunter (erstellt den `vendor/`-Ordner):
   ```bash
   composer install
   ```

4. **Datenbank in phpMyAdmin importieren:**
   * Öffne im Browser **phpMyAdmin** unter `http://localhost/phpmyadmin`.
   * Erstelle links über **Neu** eine leere Datenbank mit dem Namen `course_management`.
   * Wähle die neue Datenbank aus, klicke oben auf **Importieren** und lade die Datei `database/course_management.sql` hoch.

5. **Konfiguration anlegen (Datenbank & Mailer):**
   * Kopiere die Beispiel-Konfigurationsdateien im Ordner `config/`:
     * `config/database.yaml.example` -> `config/database.yaml`
     * `config/mail.yaml.example` -> `config/mail.yaml`

   * Öffne **`config/database.yaml`** und trage die lokalen XAMPP-Datenbankdaten ein (Standard bei XAMPP: Host `localhost`, Datenbank `course_management`, User `root`, Passwort leer).
   * Öffne **`config/mail.yaml`** und hinterlege unter `app.base_url` deine lokale Projekt-URL (z. B. `http://localhost/course_management/public/index.php`) sowie unter `mailer` deinen SMTP-Zugang (oder ein lokales Test-Tool wie *Mailtrap*).

6. **Anwendung im Browser öffnen:**
   Rufe das Projekt über deinen lokalen Apache-Server auf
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
│   │   ├── css/            # Stylesheets
│   │   └── js/             # JavaScript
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



## Architektur

Das Projekt basiert auf dem Architekturmuster MVC (Model-View-Controller). Dabei wird die Anwendung in drei Verantwortungsbereiche unterteilt, um die Datenverarbeitung, Anwendungslogik und Darstellung voneinander zu trennen.
Die drei Bestandteile übernehmen folgende Aufgaben:

* **Model**: Verantwortlich für die Datenstruktur und die Verwaltung der Objektdaten.

* **View**: Zuständig für die Darstellung der Inhalte und die Ausgabe der Benutzeroberfläche.

* **Controller**: Vermittelt zwischen Model und View, verarbeitet Benutzereingaben und steuert den Ablauf der Anwendung.

Der grundsätzliche Ablauf innerhalb der MVC-Architektur sieht folgendermaßen aus:

```mermaid
flowchart LR
    View[View] -.->|Benutzereingabe| Controller[Controller]
    Controller -->|Daten anfragen| Model[Model]
    Model -->|Daten zurückgeben| Controller
    Controller -->|Ausgabe| View
```

### Umsetzung im Projekt

Die Anwendung orientiert sich an der MVC-Architektur und wurde um Repositorys sowie eine Service-Klasse erweitert. Die einzelnen Komponenten übernehmen dabei folgende Aufgaben:

- **Models:** Bilden die Datenobjekte der Anwendung ab. Sie legen deren Eigenschaften fest und kapseln den Zugriff auf die jeweiligen Daten.
- **Repositories:** Übernehmen die Kommunikation mit der Datenbank. Sie führen SQL-Abfragen aus, um Daten auszulesen, zu speichern, zu ändern oder zu löschen.
- **Controller:** Steuern den Ablauf der Anwendung und verarbeiten die Benutzereingaben. Sie greifen auf die Repositorys zu, um benötigte Daten abzurufen und weiterzuverarbeiten. Die Geschäftslogik befindet sich größtenteils innerhalb der Controller.
- **Services:** Kapseln ausgelagerte Funktionen, die nicht direkt im Controller umgesetzt werden sollen. 
- **Views:** Sind für die Darstellung der Inhalte zuständig und erzeugen das HTML für die Benutzeroberfläche. 

Der Datenfluss innerhalb des Projekts lässt sich vereinfacht folgendermaßen darstellen:

```mermaid
flowchart TD
    UI[Oberfläche / Anzeige] -->|1. Nutzer-Interaktion| Controller[Controller]

    Controller -->|2. Daten anfragen & erhalten| Repo[Repository]
    Repo -->|3. SQL-Abfragen| DB[(Datenbank)]
    Repo -->|4. Daten prüfen & formen| Model[Model]

    Controller -.-> Service[Service]
    Service -.-> Repo

    Controller -->|5. render| View[View]
    View -.->|6. zeigt fertige Seite| UI
```

## OOP

Das gesamte Projekt ist objektorientiert aufgebaut. Der Code ist in übersichtliche Klassen und Objekte unterteilt, um eine klare Struktur zu schaffen und die Wartbarkeit sowie Erweiterbarkeit des Projekts zu erleichtern.

Dabei werden folgende grundlegende Konzepte der objektorientierten Programmierung eingesetzt:

* **Kapselung (Encapsulation)**: Eigenschaften innerhalb der Klassen sind als private deklariert. Dadurch wird verhindert, dass Daten unkontrolliert von außen verändert werden können.

* **Vererbung (Inheritance)**: Die View-Klassen erben von einer zentralen Basisklasse. Dadurch können gemeinsame Funktionen und Eigenschaften zentral definiert und wiederverwendet werden.

* **Komposition (Composition)**: Benötigte Hilfsobjekte werden als private Eigenschaften in den Klassen verwaltet und im Konstruktor initialisiert. Dadurch stehen sie allen Methoden der jeweiligen Klasse zur Verfügung und müssen nicht mehrfach erstellt werden.

### SOLID-Prinzipien

Ergänzend zu den grundlegenden OOP-Konzepten orientiert sich die Klassenstruktur an den fünf SOLID-Prinzipien. Diese dienen als Leitlinien für eine übersichtliche, wartbare und erweiterbare Softwarearchitektur.

* **Single Responsibility**: Jede Klasse hat eine klar definierte Aufgabe und ist für einen bestimmten Verantwortungsbereich zuständig.

* **Open/Closed**: Klassen sollen erweiterbar sein, ohne dass bereits bestehender Code dafür geändert werden muss.

* **Liskov Substitution**: Objekte einer Unterklasse sollen überall dort eingesetzt werden können, wo die jeweilige Basisklasse erwartet wird.

* **Interface Segregation**: Klassen sollen nur die Methoden implementieren müssen, die sie tatsächlich benötigen.

* **Dependency Inversion**: Abhängigkeiten sollen möglichst auf Abstraktionen statt auf konkrete Implementierungen ausgerichtet sein.



## Funktionen
coming soon...

## Weiterentwicklung

coming soon...