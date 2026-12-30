<?php

namespace Nip\Config\FileParser;

use Nip\Config\Exception\ParseException;
use Nip\Config\Exception\UnsupportedFormatException;
use Symfony\Component\Yaml\Exception\ParseException as YamlParseException;
use Symfony\Component\Yaml\Yaml as SymfonyYaml;

/**
 * Class Yaml
 * @package Nip\Config\FileParser
 */
class Yaml extends AbstractFileParser
{
    /**
     * {@inheritDoc}
     * Loads a YAML file as an array. An empty file gives an empty array.
     *
     * @throws ParseException             If the file is not valid YAML
     * @throws UnsupportedFormatException If the YAML is a single value
     */
    public function parse()
    {
        try {
            $data = SymfonyYaml::parseFile($this->getPath(), SymfonyYaml::PARSE_CONSTANT);
        } catch (YamlParseException $exception) {
            throw new ParseException($exception->getMessage(), 0, $exception);
        }

        $data = $data ?? [];
        if (!is_array($data)) {
            throw new UnsupportedFormatException(
                sprintf('The YAML file "%s" does not contain a mapping or a list', $this->getPath())
            );
        }

        return $data;
    }

    /**
     * {@inheritDoc}
     */
    public function getSupportedExtensions()
    {
        return ['yaml', 'yml'];
    }
}
