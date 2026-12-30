<?php

namespace Nip\Config\Tests\Loaders;

use Nip\Config\Config;
use Nip\Config\Exception\ParseException;
use Nip\Config\Exception\UnsupportedFormatException;
use Nip\Config\Factory;
use Nip\Config\Tests\AbstractTest;

/**
 * Class FileLoaderTest
 * @package Nip\Config\Tests\Loaders
 */
class FileLoaderTest extends AbstractTest
{
    /**
     * @dataProvider formats
     */
    public function test_loads_format(string $file)
    {
        $expected = ['database' => ['host' => 'localhost', 'port' => 3306, 'debug' => true]];

        self::assertEquals($expected, Factory::fromFile($this->path($file)));

        $config = Factory::fromFile($this->path($file), true);
        self::assertInstanceOf(Config::class, $config);
        self::assertSame(3306, $config->get('database.port'));
        self::assertTrue($config->get('database.debug'));
    }

    public static function formats(): array
    {
        return [['settings.yaml'], ['settings.yml'], ['settings.json'], ['settings.xml']];
    }

    public function test_empty_yaml_is_empty_config()
    {
        self::assertSame([], Factory::fromFile($this->path('empty.yaml')));
    }

    /**
     * @dataProvider brokenFiles
     */
    public function test_broken_file_throws_parse_exception(string $file)
    {
        $this->expectException(ParseException::class);
        @Factory::fromFile($this->path($file));
    }

    public static function brokenFiles(): array
    {
        return [['broken.yaml'], ['broken.json'], ['broken.xml'], ['broken.ini']];
    }

    /**
     * @dataProvider unsupportedFiles
     */
    public function test_unsupported_content_or_extension(string $file)
    {
        $this->expectException(UnsupportedFormatException::class);
        Factory::fromFile($this->path($file));
    }

    public static function unsupportedFiles(): array
    {
        return [['scalar.yaml'], ['scalar.json'], ['scalar.xml'], ['settings.txt']];
    }

    protected function path(string $file): string
    {
        return dirname(__DIR__, 2) . '/fixtures/formats/' . $file;
    }
}
