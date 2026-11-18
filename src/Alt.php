<?php

namespace Klxm\Meta;

use Klxm\Meta\Media\MediaMeta;
use Redaxo\Core\MediaPool\Media;
use Throwable;

use function trim;

/**
 * Alternativtext von Bildern aus dem Medienpool – eine Regel für alle AddOns:
 *
 *  1. ein ausdrücklich angegebener Text (z. B. im Editor oder Block überschrieben) gilt,
 *  2. als dekorativ markierte Medien bekommen `alt=""`,
 *  3. sonst der Alternativtext in der Sprache (Standard: aktuelle Sprache),
 *  4. ohne Alternativtext auf Wunsch der Titel des Mediums, sonst leer.
 *
 *     <img src="…" alt="<?= escape(Alt::attribute('bild.jpg')) ?>">
 */
final class Alt
{
    /**
     * Alternativtext des Mediums: '' bei dekorativ, null wenn keiner gepflegt ist (Aufrufer entscheidet).
     *
     * @param int|null $languageId Sprache (Standard: aktuelle)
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
            // Spalten noch nicht angelegt (vor `console migrate`)
            return null;
        }
        if ($meta->decorative) {
            return '';
        }
        $alt = trim($meta->alt);

        return '' === $alt ? null : $alt;
    }

    /** Ist das Medium als dekorativ markiert (alt="")? */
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
     * Wert für das alt-Attribut – immer ein String.
     *
     * @param string|null $override ausdrücklicher Text (null = aus dem Medienpool; '' = dekorativ)
     * @param bool $titleFallback ohne Alternativtext den Titel des Mediums nehmen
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
