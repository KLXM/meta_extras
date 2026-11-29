@AGENTS.md

# klxm/meta_extras – Orientierung für Claude Code

- Klein: drei Klassen. Einstieg `src/Alt.php` (Regel für Alt-Texte, von anderen AddOns aufgerufen) und
  `src/Media/MediaMeta.php` (Felder im Medienpool).
- Doku: `README.md` (Felder, Regel in vier Schritten, Hinweis zu Kollisionen bei `migrate`).
- Wer `Alt` ändert, ändert die Ausgabe in fluid, tiptap und image_editor – Tests in `tests/AltTest.php` erweitern.
- Lokale Testinstallation: ein REDAXO 6 mit Medienpool, AddOn per Composer-Pfad-Repository, danach
  `bin/console migrate` und `bin/console cache:clear`.
