# View
ByTIC Config component

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/config.svg?style=flat-square)](https://packagist.org/packages/bytic/config)
[![Latest Stable Version](https://poser.pugx.org/bytic/config/v/stable)](https://packagist.org/packages/bytic/config)
[![Latest Unstable Version](https://poser.pugx.org/bytic/config/v/unstable)](https://packagist.org/packages/bytic/config)

[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Tests](https://github.com/bytic/config/actions/workflows/tests.yml/badge.svg)](https://github.com/bytic/config/actions/workflows/tests.yml)
[![SensioLabsInsight](https://insight.sensiolabs.com/projects/92329f47-7940-4b14-91e9-45330b887bdd/mini.png)](https://insight.sensiolabs.com/projects/92329f47-7940-4b14-91e9-45330b887bdd)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/config.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/config)
[![StyleCI](https://styleci.io/repos/119902214/shield?branch=master)](https://styleci.io/repos/119902214)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/config.svg?style=flat-square)](https://packagist.org/packages/bytic/config)

## Compatibility

PHP 8.0 or later and Symfony Config 5, 6, 7, or 8 are supported. Symfony
versions have their own PHP requirements; Symfony 8 requires PHP 8.4 or later.
Existing `Nip\Config` classes, the `config()` helper, and INI/PHP loading remain
available. JSON, YAML (`.yaml` and `.yml`, read with Symfony Yaml) and XML files
can be loaded too. Values can be checked with Symfony's configuration tree (see
below). Symfony's loader APIs are not exposed.

The console commands remain based on ByTIC Console. Subclasses overriding their
`configure()` method must declare `: void` for compatibility with Symfony Console 8.

## Usage

```php
use Nip\Config\Factory;

$config = Factory::fromFile('config.ini', true);
$value = $config->get('section.key', 'default');
```

### Check values with a configuration tree

Describe the values with Symfony's `ConfigurationInterface`:

```php
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class MailConfiguration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $tree = new TreeBuilder('mail');
        $tree->getRootNode()
            ->children()
                ->scalarNode('from')->isRequired()->end()
                ->integerNode('port')->defaultValue(25)->end()
            ->end();

        return $tree;
    }
}
```

`process()` returns a new `Config` with the defaults filled in. It throws Symfony's
`InvalidConfigurationException` when a value is missing, unknown or of the wrong type:

```php
$mail = config()->process(new MailConfiguration(), 'mail');
$mail->get('port'); // 25
```

Nothing is checked unless you call `process()`.

# Inspiration
* https://github.com/caseyamcl/configula
