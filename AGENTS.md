# AGENTS.md – Regeln für Beiträge (Menschen und KI)

**klxm/meta_extras** ist der gemeinsame Ort für Metafelder, die mehrere AddOns teilen – damit nie zwei AddOns
dieselbe Spalte anlegen. Bisher: Alternativtext je Sprache und „dekorativ“ für Bilder. Composer: `klxm/meta_extras`
(ersetzt `klxm/klxm_meta` per `replace`), verlangt nur `redaxo/core` ^6. Genutzt von fluid, tiptap und image_editor;
läuft ohne fluid.

## Aufbau

- `src/` (Namespace `Klxm\Meta\`): `MetaAddon` (leer, nur AddOn-Klasse), `Media/MediaMeta`
  (`#[AsMetaSchema(MetaEntity::Media)]`, Spalten `meta_alt` in `rex_media_translation`, `meta_decorative` in
  `rex_media`), `Alt` (eine Regel für das alt-Attribut: `of()`, `isDecorative()`, `attribute()`).
- Felder sind `MetaSchema`-Klassen des Cores: der Core findet sie selbst und legt die Spalten bei
  `php bin/console migrate` an. Jede Spalte gehört genau einem Schema.
- `lang/` (Schlüssel `meta_extras_*`), `docs/screenshots/`, `tests/AltTest.php`.

## Regeln

- Anmeldung nur über Attribut-Klassen des Cores (`#[AsMetaSchema]`, Feld-Attribute wie `#[Text]`, `#[Translated]`).
- Neue Felder nur, wenn sie wirklich mehrere AddOns teilen; Spaltennamen und Daten bestehender Felder nie ändern
  (andere AddOns und Projekte lesen sie). Schema nur additiv.
- Texte nur über `lang/de_de.lang` und `lang/en_gb.lang` (beide pflegen); Felder in der Sprache der Redaktion,
  Konsole englisch.
- Code-Kommentare sind hier bisher deutsch; Commit-Texte, `CHANGELOG.md` und `README.md` englisch – so beibehalten.
- Backend nur mit Komponenten und Styles des Cores; alle KLXM-AddOns einheitlich aufgebaut.
- Testdateien des Cores (`tests/`, `.tools/fixtures`) nie ändern.
- Paketnamen nicht weiter umbenennen (Umbenennung von `klxm_meta` ist erledigt, `replace` bleibt); veröffentlichte
  Tags nie verschieben; neue Version `1.0.0-beta.N`, Release auf GitHub mit Text aus `CHANGELOG.md`.
- README: Hinweis „Compatible with fluid“ und Screenshot; GitHub-Beschreibung beginnt mit „REDAXO 6 AddOn :: “.
- Keine Geheimnisse oder Kundendaten in Repo, Tests und Commits.

## Prüfen vor dem Commit

- `php -l` auf geänderte PHP-Dateien.
- Tests: `REDAXO_BOOTSTRAP=/pfad/.tools/bootstrap.php vendor/bin/phpunit -c phpunit.dist.xml` (ohne Bootstrap
  werden sie übersprungen).
- Neues Feld: in einer Installation `php bin/console migrate`, Medienpool öffnen, Feld erscheint nur bei Bildern.
- Eintrag in `CHANGELOG.md`, README nachziehen.
