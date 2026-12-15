<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class UploadTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        $this->file = tempnam(sys_get_temp_dir(), 'upl');
    }

    protected function tearDown(): void
    {
        @unlink($this->file);
    }

    public function test_png_is_recognised_by_content(): void
    {
        // 1x1 transparent PNG
        file_put_contents($this->file, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='
        ));

        $this->assertSame('png', image_extension($this->file));
    }

    public function test_php_file_pretending_to_be_an_image_is_rejected(): void
    {
        file_put_contents($this->file, '<?php system($_GET["c"]);');

        $this->assertNull(image_extension($this->file));
    }

    public function test_no_file_means_no_image(): void
    {
        $this->assertNull(store_uploaded_image(null));
        $this->assertNull(store_uploaded_image(['error' => UPLOAD_ERR_NO_FILE]));
    }

    public function test_too_large_file_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        store_uploaded_image(['error' => UPLOAD_ERR_OK, 'size' => MAX_UPLOAD_BYTES + 1, 'tmp_name' => $this->file]);
    }

    public function test_delete_image_cannot_leave_the_upload_folder(): void
    {
        $outside = dirname(UPLOAD_DIR) . '/keep-me.txt';
        file_put_contents($outside, 'x');

        delete_image('../keep-me.txt');

        $this->assertFileExists($outside);
        unlink($outside);
    }
}
