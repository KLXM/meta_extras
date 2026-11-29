<?php

namespace Klxm\Meta;

use Klxm\Meta\Media\MediaMeta;
use Redaxo\Core\MediaPool\Media;
use Throwable;

use function trim;

/**
 * Alt text of images from the media pool – one rule for all add-ons:
 *
 *  1. an explicitly given text (e.g. overridden in the editor or block) wins,
 *  2. media marked as decorative get `alt=""`,
 *  3. otherwise the alt text in the language (default: current language),
 *  4. without alt text optionally the title of the medium, otherwise empty.
 *
 *     <img src="…" alt="<?= escape(Alt::attribute('image.jpg')) ?>">
 */
final class Alt
{
    /**
     * Alt text of the medium: '' if decorative, null if none is maintained (caller decides).
     *
     * @param int|null $languageId language (default: current)
     */
    public static function of(Media|string|null $media, ?int $languageId = null): ?string
    {
        $media = self::media($media, $languageId);
        if (null === $media) {
            return null;
        }
        if (!MediaMeta::isImage($media)) {
            return null;
        }
        try {
            $meta = MediaMeta::of($media);
        } catch (Throwable) {
            // columns not created yet (before `console migrate`)
            return null;
        }
        if ($meta->decorative) {
            return '';
        }
        $alt = trim($meta->alt);

        return '' === $alt ? null : $alt;
    }

    /** Is the medium marked as decorative (alt="")? */
    public static function isDecorative(Media|string|null $media): bool
    {
        $media = self::media($media, null);
        try {
            return null !== $media && MediaMeta::of($media)->decorative;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Value for the alt attribute – always a string.
     *
     * @param string|null $override explicit text (null = from the media pool; '' = decorative)
     * @param bool $titleFallback use the title of the medium if there is no alt text
     */
    public static function attribute(Media|string|null $media, ?string $override = null, bool $titleFallback = true, ?int $languageId = null): string
    {
        if (null !== $override) {
            return trim($override);
        }
        $alt = self::of($media, $languageId);
        if (null !== $alt) {
            return $alt;
        }
        if ($titleFallback) {
            return trim(self::media($media, $languageId)?->title ?? '');
        }

        return '';
    }

    private static function media(Media|string|null $media, ?int $languageId): ?Media
    {
        if ($media instanceof Media) {
            return null === $languageId || $languageId === $media->languageId ? $media : Media::get($media->fileName, $languageId);
        }
        if (null === $media || '' === $media) {
            return null;
        }
        try {
            return Media::get($media, $languageId);
        } catch (Throwable) {
            return null;
        }
    }
}
