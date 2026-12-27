<?php

declare(strict_types=1);

namespace Netgen\Bundle\OpenGraphBundle\Tests\Stubs;

use DOMDocument;

/**
 * Stands for the value of the XML text field type, whose package is optional.
 */
final class XmlTextValue
{
    public DOMDocument $xml;

    public function __construct(string $xml)
    {
        $this->xml = new DOMDocument();
        $this->xml->loadXML($xml);
    }
}
