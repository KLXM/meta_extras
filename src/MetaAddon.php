<?php

namespace Klxm\Meta;

use Redaxo\Core\Addon\Addon;

/**
 * meta_extras: Extras zur MetaInfo des Cores, gemeinsam für mehrere AddOns. Die Felder sind {@see \Redaxo\Core\MetaInfo\MetaSchema}-Klassen in src/ –
 * der Core findet sie selbst, legt die Spalten bei `console migrate` an und zeigt sie in den Formularen.
 *
 * Medien: {@see Media\MediaMeta} (Alternativtext je Sprache, dekorativ), Auswertung über {@see Alt}.
 */
final class MetaAddon extends Addon {}
