<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class MenuImageAssetsTest extends TestCase
{
    #[Test]
    public function every_seeded_menu_image_matches_a_public_asset_exactly(): void
    {
        $projectRoot = dirname(__DIR__, 2);
        $seeder = file_get_contents($projectRoot.'/database/seeders/MenuSeeder.php');

        preg_match_all("/'gambar'\\s*=>\\s*'([^']+)'/", $seeder, $matches);

        $seededImages = $matches[1];
        $publicImages = array_map(
            basename(...),
            glob($projectRoot.'/public/images/menus/*') ?: []
        );

        $this->assertNotEmpty($seededImages);

        foreach ($seededImages as $image) {
            $this->assertMatchesRegularExpression(
                '/^[a-z0-9]+(?:-[a-z0-9]+)*\\.(?:jpe?g|png)$/',
                $image,
                "Menu image [{$image}] must use a lowercase kebab-case filename."
            );
            $this->assertContains(
                $image,
                $publicImages,
                "Menu image [{$image}] does not exactly match a file in public/images/menus."
            );
        }
    }
}
