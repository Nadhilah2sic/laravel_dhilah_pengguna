<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tampilan memakai Vite; tes tidak perlu menunggu `npm run build`.
        $this->withoutVite();
    }
}
