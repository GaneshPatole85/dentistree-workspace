<?php

namespace Tests\Unit;

use App\Support\PhoneFormatter;
use PHPUnit\Framework\TestCase;

class PhoneFormatterTest extends TestCase
{
    public function test_normalizes_various_indian_phone_formats(): void
    {
        $this->assertSame('919869331061', PhoneFormatter::normalize('9869331061'));
        $this->assertSame('919869331061', PhoneFormatter::normalize('09869331061'));
        $this->assertSame('919869331061', PhoneFormatter::normalize('+91 9869331061'));
        $this->assertSame('919869331061', PhoneFormatter::normalize('919869331061'));
        $this->assertSame('', PhoneFormatter::normalize(null));
    }
}
