<?php

namespace Suceleste\Steam\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use Suceleste\Steam\SteamServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            SteamServiceProvider::class,
        ];
    }
}
