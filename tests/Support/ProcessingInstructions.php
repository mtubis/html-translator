<?php

declare(strict_types=1);

namespace HtmlTranslator\Tests\Support;

use Dom\Comment;
use Dom\HTMLDocument;
use Dom\XPath;

/**
 * PHP 8.7 parses "<?target data?>" as a processing instruction, earlier versions as the comment "?target data?" (#115).
 * Turning those comments into the nodes PHP 8.7 creates lets the tests cover them on every PHP version.
 */
trait ProcessingInstructions
{
    private static function parseProcessingInstructions(HTMLDocument $document): void
    {
        foreach (new XPath($document)->query('//comment()') as $comment) {
            if ($comment instanceof Comment && 1 === preg_match('/^\?([a-z]+) (.*)\?$/s', $comment->data, $match)) {
                $comment->parentNode?->replaceChild($document->createProcessingInstruction($match[1], $match[2]), $comment);
            }
        }
    }
}
