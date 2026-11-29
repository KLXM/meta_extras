<?php

namespace Klxm\Meta;

use Redaxo\Core\Addon\Addon;

/**
 * meta_extras: extras for the core's MetaInfo, shared by several add-ons. The fields are {@see \Redaxo\Core\MetaInfo\MetaSchema} classes in src/ –
 * the core finds them itself, creates the columns on `console migrate` and shows them in the forms.
 *
 * Media: {@see Media\MediaMeta} (alt text per language, decorative), evaluation via {@see Alt}.
 */
final class MetaAddon extends Addon {}
