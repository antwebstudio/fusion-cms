<?php

namespace Fusion\Tests\Unit\Services\Builders;

use Fusion\Services\Builders\GeneratedModels;
use Illuminate\Filesystem\Filesystem;
use PHPUnit\Framework\TestCase;

class GeneratedModelsTest extends TestCase
{
    private $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir().'/fusion-models-'.uniqid();

        mkdir("{$this->directory}/Collections", 0777, true);
    }

    protected function tearDown(): void
    {
        GeneratedModels::useDirectory(null);

        (new Filesystem())->deleteDirectory($this->directory);
    }

    public function testModelsAreKeptInThePackageByDefault()
    {
        $this->assertSame(fusion_path('src/Models').DIRECTORY_SEPARATOR.'Settings/Site.php', GeneratedModels::path('Settings/Site.php'));
    }

    public function testModelsAreLoadedFromACustomDirectory()
    {
        $class = $this->generate($this->directory, 'custom');

        $this->assertFalse(class_exists($class, false));

        GeneratedModels::useDirectory($this->directory.'/');

        $this->assertSame($this->directory.DIRECTORY_SEPARATOR.'Settings/Site.php', GeneratedModels::path('Settings/Site.php'));
        $this->assertTrue(class_exists($class));
        $this->assertSame('custom', $class::SOURCE);
    }

    public function testAModelOfTheDefaultDirectoryIsNotUsedForACustomOne()
    {
        $class = $this->generate(fusion_path('src/Models'), 'default');

        try {
            GeneratedModels::useDirectory($this->directory);

            $this->assertFalse(class_exists($class));

            // Found once it has been generated for the custom directory.
            $this->generate($this->directory, 'custom', class_basename($class));

            $this->assertTrue(class_exists($class));
            $this->assertSame('custom', $class::SOURCE);
        } finally {
            unlink(fusion_path('src/Models/Collections/'.class_basename($class).'.php'));
        }
    }

    public function testOtherFusionClassesAreLeftToComposer()
    {
        GeneratedModels::useDirectory($this->directory);

        $this->assertTrue(class_exists(\Fusion\Models\Directory::class));
        $this->assertTrue(class_exists(\Fusion\Services\Builders\Matrix::class));
    }

    private function generate($directory, $source, $name = null)
    {
        $name = $name ?? 'Generated'.uniqid();

        file_put_contents(
            "{$directory}/Collections/{$name}.php",
            "<?php\n\nnamespace Fusion\\Models\\Collections;\n\nclass {$name}\n{\n    const SOURCE = '{$source}';\n}\n"
        );

        return "Fusion\\Models\\Collections\\{$name}";
    }
}
