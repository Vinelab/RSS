<?php

namespace Vinelab\Rss\Tests;

use SimpleXMLElement;
use PHPUnit\Framework\TestCase;
use Vinelab\Rss\Article;

class ArticleTest extends TestCase
{
    public function test_enclosure_attributes_are_parsed_without_deprecations()
    {
        $xml = new SimpleXMLElement(
            '<item><enclosure url="http://example.com/a.mp3" length="123" type="audio/mpeg"/></item>'
        );

        $deprecations = [];
        set_error_handler(function ($no, $str) use (&$deprecations) {
            $deprecations[] = $str;

            return true;
        }, E_DEPRECATED);

        try {
            $article = Article::make($xml);
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $deprecations);
        $this->assertEquals(
            ['url' => 'http://example.com/a.mp3', 'length' => '123', 'type' => 'audio/mpeg'],
            $article->enclosure
        );
    }
}
