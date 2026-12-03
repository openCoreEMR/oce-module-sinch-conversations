<?php

/**
 * Unit tests for versioned Bootstrap assets
 *
 * @package   OpenCoreEMR
 * @link      https://opencoreemr.com
 * @license   GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenCoreEMR\Modules\SinchConversations\Tests\Unit\Render;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFilter;

class BootstrapAssetsTest extends TestCase
{
    #[DataProvider('templateProvider')]
    public function testBootstrapAssetsIncludeTheEncodedAssetVersion(string $template): void
    {
        $twig = new Environment(new FilesystemLoader(dirname(__DIR__, 3) . '/templates'));
        $twig->addGlobal('webroot', '/openemr');
        $twig->addGlobal('assetVersion', 'release+1&next');
        $twig->addFilter(new TwigFilter('attr_url', urlencode(...)));
        foreach (['attr', 'text', 'xlt'] as $filter) {
            $twig->addFilter(new TwigFilter($filter, static fn(?string $value): string => $value ?? ''));
        }
        $twig->addFilter(new TwigFilter(
            'xlj',
            static fn(string $value): string => json_encode($value, JSON_THROW_ON_ERROR),
            ['is_safe' => ['html']]
        ));

        $html = $twig->render($template);
        $assetBase = '/openemr/public/assets/bootstrap/dist/';
        $version = '?v=release%2B1%26next';

        $this->assertStringContainsString('href="' . $assetBase . 'css/bootstrap.min.css' . $version . '"', $html);
        $this->assertStringContainsString(
            'src="' . $assetBase . 'js/bootstrap.bundle.min.js' . $version . '"',
            $html
        );
    }

    /** @return array<string, array{string}> */
    public static function templateProvider(): array
    {
        return [
            'conversation' => ['conversation/thread.html.twig'],
            'inbox' => ['inbox/list.html.twig'],
            'settings' => ['settings/config.html.twig'],
        ];
    }
}
