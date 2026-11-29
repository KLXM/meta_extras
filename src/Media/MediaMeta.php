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
 * Accessibility of media: alt text per language (column `meta_alt` in rex_media_translation) and
 * "decorative" (column `meta_decorative` in rex_media) – a decorative image gets `alt=""` everywhere.
 *
 * Best read via {@see \Klxm\Meta\Alt}, which keeps the rules (decorative, fallback) in one place.
 */
#[AsMetaSchema(MetaEntity::Media)]
final class MediaMeta extends MetaSchema
{
    #[Text(new Translatable('meta_extras_alt'), new Translatable('meta_extras_alt_note'))]
    #[Translated]
    public string $alt = '';

    #[Checkbox(new Translatable('meta_extras_decorative'), new Translatable('meta_extras_decorative_note'))]
    public bool $decorative = false;

    /** Image formats that need an alt text */
    public const array IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'bmp', 'tif', 'tiff', 'heic'];

    /** Alt text and "decorative" only for images; on upload the type is still unknown, then visible */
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
        // database row when editing
        $type = method_exists($media, 'getValue') ? (string) $media->getValue('filetype') : '';

        return str_starts_with($type, 'image/');
    }
}
