<?php

namespace Nip\Config\FileParser;

use InvalidArgumentException;
use Nip\Config\Exception\ParseException;
use Nip\Config\Exception\UnsupportedFormatException;
use Symfony\Component\Config\Util\XmlUtils;

/**
 * Class Xml
 * @package Nip\Config\FileParser
 */
class Xml extends AbstractFileParser
{
    /**
     * {@inheritDoc}
     * Loads the children and attributes of the root element as an array, with
     * the conversion Symfony uses for its own XML configuration.
     *
     * @throws ParseException             If the file is not valid XML
     * @throws UnsupportedFormatException If the root element holds only text
     */
    public function parse()
    {
        try {
            $document = XmlUtils::loadFile($this->getPath());
        } catch (InvalidArgumentException $exception) {
            throw new ParseException(
                sprintf('The XML file "%s" is not valid: %s', $this->getPath(), $exception->getMessage()),
                0,
                $exception
            );
        }

        $data = XmlUtils::convertDomElementToArray($document->documentElement) ?? [];
        if (!is_array($data)) {
            throw new UnsupportedFormatException(
                sprintf('The root element of the XML file "%s" does not contain elements', $this->getPath())
            );
        }

        return $data;
    }

    /**
     * {@inheritDoc}
     */
    public function getSupportedExtensions()
    {
        return ['xml'];
    }
}
