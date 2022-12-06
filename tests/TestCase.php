<?php

declare(strict_types=1);

namespace Tests;

class TestCase extends \PHPUnit\Framework\TestCase
{
    public function getFixturePath(string $path): string
    {
        return realpath(__DIR__ . DIRECTORY_SEPARATOR . 'fixtures' . DIRECTORY_SEPARATOR . $path);
    }

    public function getFixtureContents(string $path): string
    {
        return file_get_contents($this->getFixturePath($path));
    }
}