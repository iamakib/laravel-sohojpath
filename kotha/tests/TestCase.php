<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();   // টেস্টে CSS/JS বিল্ড লাগবে না (npm run build ছাড়াই চলবে)
    }
}
