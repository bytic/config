<?php

declare(strict_types=1);

namespace Nip\Config\Tests;

use Nip\Config\Config;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * Class ConfigProcessTest
 * @package Nip\Config\Tests
 */
class ConfigProcessTest extends AbstractTest
{
    public function test_process_adds_defaults_and_keeps_original()
    {
        $config = new Config(['mail' => ['from' => 'a@example.com', 'hosts' => ['one', 'two']]]);

        $mail = $config->process($this->definition(), 'mail');

        self::assertInstanceOf(Config::class, $mail);
        self::assertSame(['from' => 'a@example.com', 'hosts' => ['one', 'two'], 'port' => 25], $mail->toArray());
        self::assertFalse($config->has('mail.port'));
    }

    public function test_process_whole_config_and_nested_key()
    {
        $values = ['from' => 'a@example.com', 'port' => 587];

        self::assertSame(587, (new Config($values))->process($this->definition())->get('port'));
        self::assertSame(
            587,
            (new Config(['app' => ['mail' => $values]]))->process($this->definition(), 'app.mail')->get('port')
        );
    }

    /**
     * @dataProvider invalidValues
     */
    public function test_process_rejects_invalid_values(array $config, string $message)
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage($message);

        (new Config($config))->process($this->definition(), 'mail');
    }

    public static function invalidValues(): array
    {
        return [
            'missing key' => [[], '"mail"'],
            'missing value' => [['mail' => ['port' => 1]], '"mail"'],
            'wrong type' => [['mail' => ['from' => 'a', 'port' => 'abc']], '"mail.port"'],
            'unknown option' => [['mail' => ['from' => 'a', 'prot' => 1]], '"prot"'],
            'not an array' => [['mail' => 'text'], '"mail"'],
        ];
    }

    private function definition(): ConfigurationInterface
    {
        return new class () implements ConfigurationInterface {
            public function getConfigTreeBuilder(): TreeBuilder
            {
                $tree = new TreeBuilder('mail');
                $tree->getRootNode()
                    ->children()
                        ->scalarNode('from')->isRequired()->end()
                        ->integerNode('port')->defaultValue(25)->end()
                        ->arrayNode('hosts')->scalarPrototype()->end()->end()
                    ->end();

                return $tree;
            }
        };
    }
}
