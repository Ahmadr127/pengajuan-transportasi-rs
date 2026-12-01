<?php

namespace Tests\Feature;

use Tests\TestCase;

class HttpsUrlTest extends TestCase
{
    public function test_generated_urls_use_https(): void
    {
        $this->assertStringStartsWith('https://', asset('images/logo.png'));
        $this->assertStringStartsWith('https://', route('login.store'));
        $this->assertStringStartsWith('https://', url('/login'));
    }
}
