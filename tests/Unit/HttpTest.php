<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class HttpTest extends TestCase
{
    public function test_escape_html(): void
    {
        $this->assertSame('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', e('<script>alert("x")</script>'));
        $this->assertSame('', e(null));
    }
}
