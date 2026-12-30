<?php

namespace Nip\Config\FileParser;

use JsonException;
use Nip\Config\Exception\ParseException;
use Nip\Config\Exception\UnsupportedFormatException;

/**
 * Class Json
 * @package Nip\Config\FileParser
 */
class Json extends AbstractFileParser
{
    /**
     * {@inheritDoc}
     * Loads a JSON file as an array
     *
     * @throws ParseException             If the file is not valid JSON
     * @throws UnsupportedFormatException If the JSON is not an object or an array
     */
    public function parse()
    {
        try {
            $data = json_decode((string) file_get_contents($this->getPath()), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new ParseException(
                sprintf('The JSON file "%s" is not valid: %s', $this->getPath(), $exception->getMessage()),
                0,
                $exception
            );
        }

        if (!is_array($data)) {
            throw new UnsupportedFormatException(
                sprintf('The JSON file "%s" does not contain an object or an array', $this->getPath())
            );
        }

        return $data;
    }

    /**
     * {@inheritDoc}
     */
    public function getSupportedExtensions()
    {
        return ['json'];
    }
}
