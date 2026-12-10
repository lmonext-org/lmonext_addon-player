<h1 align="center">LMOnext Addon: Player</h1>

<p align="center">
  Spielerstatistik für LMOnext &nbsp;·&nbsp; Player statistics for LMOnext
</p>

<p align="center">
  <a href="https://github.com/lmonext-org/core">LMOnext Core</a> ·
  <a href="https://www.liga-manager-online.org/lmonext/">Projektseite / Project page</a> ·
  <a href="./CHANGELOG.md">Changelog</a> ·
  Lizenz / License: GPL-3.0-only
</p>

<p align="center">
  <a href="#deutsch">🇩🇪 Deutsch</a> &nbsp;|&nbsp; <a href="#english">🇬🇧 English</a>
</p>

---

<a id="deutsch"></a>
# 🇩🇪 Deutsch

## Über das Addon

**Player** ergänzt LMOnext um eine frei konfigurierbare **Spielerstatistik pro Liga** (Torschützenliste, Karten, Einsätze, Scorer-Punkte usw.). Du legst selbst fest, welche Spalten es gibt und welche Werte du pflegst. In der Besucheransicht erscheint die Statistik als eigener Reiter der Liga.

Das Addon war früher Teil des Core-Pakets (bis 1.9.0-beta) und ist seitdem ein eigenständiges Addon. Es ist der Nachfolger des alten LMO-Addons „Spielerstatistik“.

## Funktionen

- **Eigene Spalten pro Liga** mit den Typen *Zahlen*, *Text* und *Formel*
- **Formelspalten**, z. B. `Tore/Spiele` oder `ROUND(Tore/Spiele,2)`. Unterstützt werden `+ − * /`, Klammern, Zahlen, Spaltennamen sowie `MIN`, `MAX` und `ROUND`. Die Formeln werden von einem eigenen Parser berechnet, es wird kein `eval()` verwendet. Eine Division durch 0 ergibt 0.
- **Spaltenrollen:** *normal*, *Verein* (Zuordnung zu einem Team der Liga) und *Spielerlink* (Link auf ein externes Spielerprofil)
- **Spieler anlegen und Werte pflegen** direkt im Admin-Bereich, inklusive **Foto-Upload** (JPG, PNG, GIF, SVG)
- **Spaltenüberschrift als Grafik:** Liegt in `assets/addon/player/` eine Grafik mit exakt dem Spaltennamen (z. B. `Tore.png`), wird sie in der Besucheransicht statt des Textes angezeigt
- **Import aus dem alten LMO:** `.stat`-Datei (optional mit der zugehörigen `.cfg`). Die Trennzeichen `§`, `|` und `#` werden automatisch erkannt. Vereinsnamen, die einem vorhandenen Team nur ähneln, kannst du in einer Prüfansicht zuordnen.
- **Konfiguration pro Liga**
  - Anzeige pro Seite (0 = alle)
  - Linkbezeichnung, ersetzt den Reiternamen (Standard: „Spielerstatistik“)
  - Vorsortierung für Besucher (Spalte) und Sortierrichtung (absteigend/aufsteigend)
  - Nullwerte ein- oder ausblenden
  - Vereinsweise Anzeige mit Vereinsfilter
  - Extra Sortierspalte
- **Sortierbare Spalten** in der Besucheransicht und Blättern über mehrere Seiten
- Deutsche und englische Oberfläche

## Voraussetzungen

- LMOnext **ab 1.9.0** (Addon-Manager)
- Für die Linkbezeichnung als Reitername wird ein Core benötigt, der den Hook `liga.tab_labels` aufruft (Core `RenderViewsTrait.php` ab 1.42.0). Bei älteren Core-Versionen funktioniert alles andere, nur der Reitername bleibt „Spielerstatistik“.

## Installation

1. ZIP des Addons herunterladen (oder dieses Repository als ZIP).
2. Im LMOnext-Admin unter **Administrator → Addons** hochladen bzw. installieren und aktivieren.
3. Die Datenbanktabellen werden beim ersten Aufruf automatisch angelegt.

Beim Deinstallieren bietet der Addon-Manager an, die Daten des Addons zu löschen. Betroffen sind dann diese Tabellen (ohne Präfix aufgeführt): `spielerstat_spalten`, `spielerstat_spieler`, `spielerstat_werte`, `spielerstat_config` und `spieler_global`.

## Benutzung

1. Liga öffnen und auf **Spielerstatistik** klicken (Button auf der Liga-Detailseite, nur sichtbar, wenn das Addon aktiv ist).
2. **Spalten anlegen** (z. B. *Verein*, *Tore*, *Spiele*, *Tore/Spiel*) und **Spieler hinzufügen**.
3. **Werte eintragen** und speichern. Formelspalten werden nach jeder Änderung neu berechnet.
4. Unter **Konfiguration** Sortierung, Seitengröße und Anzeige festlegen.
5. Besucher sehen die Statistik im Reiter der Liga.

**Import:** Eine alte Statistik lässt sich nur in eine Liga importieren, für die noch keine Spalte angelegt wurde. Der Import ersetzt die komplette bestehende Spielerstatistik dieser Liga.

## Entwicklung

- Eigenständiges Addon-Paket mit `addon.json` (siehe Addon-Manager im Core).
- Dateien: `spielerstat_lib.php` (Schema, Datenzugriff, Formel-Engine), `handler_spielerstat.php` (Admin-Aktionen), `spielerstat_import.php` (Import), `view_*.php` (Admin-Ansichten), `frontend_spielerstat.php` (Besucheransicht), `hooks_frontend.php` (Hooks), `lang/` (Übersetzungen).
- Die Entwicklungshistorie steht im [CHANGELOG](./CHANGELOG.md).

## Mitwirkende

Dietmar Kersting, Torsten Hofmann

## Lizenz

[GPL-3.0-only](https://www.gnu.org/licenses/gpl-3.0.html)

---

<a id="english"></a>
# 🇬🇧 English

## About

**Player** adds a freely configurable **player statistics table per league** to LMOnext (top scorers, cards, appearances, points, etc.). You decide which columns exist and which values you maintain. Visitors see the statistics as a separate tab of the league.

The addon used to be part of the core package (up to 1.9.0-beta) and is now a standalone addon. It is the successor of the old LMO addon "Spielerstatistik".

## Features

- **Custom columns per league** of type *number*, *text* or *formula*
- **Formula columns**, e.g. `Tore/Spiele` or `ROUND(Tore/Spiele,2)`. Supported: `+ − * /`, parentheses, numbers, column names, and `MIN`, `MAX`, `ROUND`. Formulas are evaluated by a dedicated parser, no `eval()` is used. Division by 0 yields 0.
- **Column roles:** *normal*, *club* (assignment to a team of the league) and *player link* (link to an external player profile)
- **Add players and maintain values** in the admin area, including **photo upload** (JPG, PNG, GIF, SVG)
- **Column header as image:** if `assets/addon/player/` contains an image named exactly like the column (e.g. `Tore.png`), it is shown instead of the text in the visitor view
- **Import from the old LMO:** `.stat` file (optionally with the matching `.cfg`). The separators `§`, `|` and `#` are detected automatically. Club names that only resemble an existing team can be matched in a review view.
- **Per-league configuration**
  - Rows per page (0 = all)
  - Link label, replaces the tab name (default: "Spielerstatistik")
  - Default sort column for visitors and sort direction (descending/ascending)
  - Show or hide zero values
  - Per-club display with club filter
  - Extra sort column
- **Sortable columns** in the visitor view and paging
- German and English interface

## Requirements

- LMOnext **1.9.0 or newer** (addon manager)
- To use the link label as tab name, the core must call the hook `liga.tab_labels` (core `RenderViewsTrait.php` 1.42.0 or newer). With older cores everything else works, only the tab name stays "Spielerstatistik".

## Installation

1. Download the addon ZIP (or this repository as a ZIP).
2. Upload/install and activate it in the LMOnext admin under **Administrator → Addons**.
3. The database tables are created automatically on first use.

When uninstalling, the addon manager offers to delete the addon's data. This affects these tables (listed without prefix): `spielerstat_spalten`, `spielerstat_spieler`, `spielerstat_werte`, `spielerstat_config` and `spieler_global`.

## Usage

1. Open a league and click **Spielerstatistik** (button on the league detail page, only visible while the addon is active).
2. **Create columns** (e.g. *Verein*, *Tore*, *Spiele*, *Tore/Spiel*) and **add players**.
3. **Enter values** and save. Formula columns are recalculated after every change.
4. Set sorting, page size and display under **Configuration**.
5. Visitors see the statistics in the league's tab.

**Import:** an old statistic can only be imported into a league that has no column yet. The import replaces the entire existing player statistics of that league.

## Development

- Standalone addon package with `addon.json` (see the addon manager in the core).
- Files: `spielerstat_lib.php` (schema, data access, formula engine), `handler_spielerstat.php` (admin actions), `spielerstat_import.php` (import), `view_*.php` (admin views), `frontend_spielerstat.php` (visitor view), `hooks_frontend.php` (hooks), `lang/` (translations).
- The development history is in the [CHANGELOG](./CHANGELOG.md).

## Contributors

Dietmar Kersting, Torsten Hofmann

## License

[GPL-3.0-only](https://www.gnu.org/licenses/gpl-3.0.html)
