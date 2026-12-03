<?php

namespace Tests\LoremPixelTwigExtension;

use LoremPixelTwigExtension\LoremPixelTwigExtension;
use Twig\Test\IntegrationTestCase;

class ExtensionTest extends IntegrationTestCase
{
    protected function getExtensions()
    {
        return [
            new LoremPixelTwigExtension(),
        ];
    }

    protected static function getFixturesDirectory(): string
    {
        return __DIR__.'/ExtensionFixture';
    }
}
