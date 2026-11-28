<?php

namespace Klxm\Meta\Tests;

use Klxm\Meta\Alt;
use Override;
use PHPUnit\Framework\TestCase;
use Redaxo\Core\Database\Sql;
use Redaxo\Core\Filesystem\File;
use Redaxo\Core\Filesystem\Path;
use Redaxo\Core\Language\Language;
use Redaxo\Core\MediaPool\MediaHandler;
use Redaxo\Core\MediaPool\MediaPoolCache;
use Symfony\Component\HttpFoundation\File\File as SymfonyFile;

/**
 * Regeln für den Alternativtext: dekorativ, gepflegt, Ersatz durch den Titel, ausdrücklicher Text.
 *
 * @internal
 */
final class AltTest extends TestCase
{
    private static string $file = '';

    #[Override]
    public static function setUpBeforeClass(): void
    {
        if (!KLXM_META_INTEGRATION) {
            return;
        }
        $source = Path::addonCache('meta_extras', 'meta-extras-test.gif');
        // 1×1-GIF
        File::put($source, (string) base64_decode('R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==', true));
        self::$file = MediaHandler::add(['title' => 'Testbild', 'category_id' => null, 'file' => new SymfonyFile($source)], [], subindexing: false)->fileName;
    }

    #[Override]
    public static function tearDownAfterClass(): void
    {
        if ('' !== self::$file) {
            MediaHandler::delete(self::$file);
        }
    }

    #[Override]
    protected function setUp(): void
    {
        if (!KLXM_META_INTEGRATION) {
            self::markTestSkipped('REDAXO_BOOTSTRAP fehlt');
        }
    }

    public function testRules(): void
    {
        $this->meta(alt: '', decorative: false);
        self::assertNull(Alt::of(self::$file));
        self::assertSame('Testbild', Alt::attribute(self::$file));
        self::assertSame('', Alt::attribute(self::$file, titleFallback: false));

        $this->meta(alt: 'Ein Testbild', decorative: false);
        self::assertSame('Ein Testbild', Alt::of(self::$file));
        self::assertSame('Ein Testbild', Alt::attribute(self::$file));
        self::assertSame('Eigener Text', Alt::attribute(self::$file, 'Eigener Text'));
        self::assertSame('', Alt::attribute(self::$file, ''), 'ausdrücklich dekorativ');

        $this->meta(alt: 'Ein Testbild', decorative: true);
        self::assertSame('', Alt::of(self::$file));
        self::assertSame('', Alt::attribute(self::$file));
        self::assertTrue(Alt::isDecorative(self::$file));

        self::assertNull(Alt::of('gibt-es-nicht.jpg'));
        self::assertTrue(\Klxm\Meta\Media\MediaMeta::isImage(\Redaxo\Core\MediaPool\Media::get(self::$file)));
        self::assertSame('', Alt::attribute(null));
    }

    private function meta(string $alt, bool $decorative): void
    {
        $id = Language::getCurrentId();
        Sql::factory()->setQuery('UPDATE rex_media_translation t JOIN rex_media m ON m.id = t.media_id SET t.meta_alt = ? WHERE m.filename = ? AND t.language_id = ?', [$alt, self::$file, $id]);
        Sql::factory()->setQuery('UPDATE rex_media SET meta_decorative = ? WHERE filename = ?', [$decorative ? 1 : 0, self::$file]);
        MediaPoolCache::delete(self::$file);
    }
}
