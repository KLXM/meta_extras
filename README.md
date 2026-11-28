# meta_extras – extras for the MetaInfo of REDAXO 6

One place for meta fields that several addons share, so that no two addons define the same column. Starts with
accessibility of images; more functions will follow.

> **Compatible with [fluid](https://github.com/KLXM/fluid)**, editing right on the website for REDAXO 6. meta_extras works without fluid too. With [fluid plus](https://github.com/KLXM/fluid_plus) it is built in: the alternative texts are used for every image of the elements.

Formerly `klxm/klxm_meta`. The package replaces it (`replace` in `composer.json`); the columns and their data stay the
same.

## Screenshot

![Media detail page: alternative text and the checkbox “decorative” below title and category](docs/screenshots/mediapool.png)

## Media: alternative text and “decorative”

| Field | Column | Where |
|---|---|---|
| Alternative text (per language) | `meta_alt` in `rex_media_translation` | images only |
| Decorative | `meta_decorative` in `rex_media` | images only |

The fields appear in the media pool (REDAXO 6 meta schemas, created by `php bin/console migrate`). Other file types
(videos, PDFs …) don't show them.

## One rule for all addons

```php
use Klxm\Meta\Alt;

Alt::attribute('photo.jpg');            // value for alt="…" – always a string
Alt::attribute('photo.jpg', 'Own text'); // explicit text wins ('' = decorative)
Alt::of('photo.jpg');                    // '' decorative, null not maintained, otherwise the text
Alt::isDecorative('photo.jpg');
```

1. An explicit text (overridden in an editor or block) wins.
2. Decorative images get `alt=""`.
3. Otherwise the alternative text in the language (default: current language).
4. Without alternative text the title of the medium (`titleFallback: false` turns that off).

Used by [fluid](https://github.com/KLXM/fluid), [tiptap](https://github.com/KLXM/tiptap) and
[image_editor](https://github.com/KLXM/image_editor).

## Note for projects

Meta fields in REDAXO 6 are `MetaSchema` classes; each column may belong to one schema only. A project that defines
`meta_alt` itself gets a collision message from `migrate` – use this addon's field instead.

## License

MIT, KLXM Crossmedia GmbH
