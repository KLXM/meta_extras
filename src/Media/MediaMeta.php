<?php

namespace Klxm\Meta\Media;

use Override;
use Redaxo\Core\Form\Field\Checkbox;
use Redaxo\Core\Form\Field\Text;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\MetaInfo\AsMetaSchema;
use Redaxo\Core\MetaInfo\MetaContext;
use Redaxo\Core\MetaInfo\MetaEntity;
use Redaxo\Core\MetaInfo\MetaSchema;
use Redaxo\Core\MetaInfo\Translated;
use Redaxo\Core\Translation\Translatable;

use function in_array;
use function is_object;
use function method_exists;
use function str_starts_with;
use function strtolower;

/**
 * Barrierefreiheit von Medien: Alternativtext je Sprache (Spalte `meta_alt` in rex_media_translation) und
 * „dekorativ“ (Spalte `meta_decorative` in rex_media) – ein dekoratives Bild bekommt überall `alt=""`.
 *
 * Lesen am besten über {@see \Klxm\Meta\Alt}, das die Regeln (dekorativ, Ersatz) an einer Stelle hält.
 */
#[AsMetaSchema(MetaEntity::Media)]
final class MediaMeta extends MetaSchema
{
    #[Text(new Translatable('meta_extras_alt'), new Translatable('meta_extras_alt_note'))]
    #[Translated]
    public string $alt = '';

    #[Checkbox(new Translatable('meta_extras_decorative'), new Translatable('meta_extras_decorative_note'))]
    public bool $decorative = false;

    /** Bildformate, die einen Alternativtext brauchen */
    public const array IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'bmp', 'tif', 'tiff', 'heic'];

    /** Alternativtext und „dekorativ“ nur bei Bildern; beim Hochladen ist der Typ noch offen, dann sichtbar */
    #[Override]
    public static function isFieldAllowed(string $property, MetaContext $context): bool
    {
        $subject = $context->subject;
        if (!is_object($subject)) {
            return true;
        }

        return self::isImage($subject);
    }

    public static function isImage(object $media): bool
    {
        if ($media instanceof Media) {
            return str_starts_with((string) $media->type, 'image/') || in_array(strtolower($media->getExtension()), self::IMAGE_EXTENSIONS, true);
        }
        // Datenbankzeile beim Bearbeiten
        $type = method_exists($media, 'getValue') ? (string) $media->getValue('filetype') : '';

        return str_starts_with($type, 'image/');
    }
}
