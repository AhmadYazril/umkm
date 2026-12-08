<?php

namespace Tests\Unit\Support;

use App\Support\FileUploadHelper;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class FileUploadHelperTest extends TestCase
{
    #[TestWith([-1, PHP_INT_MAX], 'unlimited_int')]
    #[TestWith(['-1', PHP_INT_MAX], 'unlimited_str')]
    #[TestWith(['', PHP_INT_MAX], 'empty')]
    #[TestWith(['512K', 524288], 'kilobytes')]
    #[TestWith(['2M', 2097152], 'megabytes')]
    #[TestWith(['1G', 1073741824], 'gigabytes')]
    #[TestWith(['4096', 4096], 'plain_bytes')]
    public function test_parse_ini_size_converts_shorthand_values_to_bytes(string|int $input, int $expected): void
    {
        $this->assertSame($expected, FileUploadHelper::parseIniSize($input));
    }

    #[TestWith([0, '0 B'], 'zero')]
    #[TestWith([500, '500 B'], 'bytes')]
    #[TestWith([1536, '1.5 KB'], 'kilobytes')]
    #[TestWith([2097152, '2 MB'], 'whole_megabytes')]
    #[TestWith([2621440, '2.5 MB'], 'fractional_megabytes')]
    public function test_format_bytes_returns_human_readable_string(int $bytes, string $expected): void
    {
        $this->assertSame($expected, FileUploadHelper::formatBytes($bytes));
    }

    public function test_get_error_message_for_code_maps_php_upload_errors_to_indonesian_messages(): void
    {
        $this->assertNull(FileUploadHelper::getErrorMessageForCode(UPLOAD_ERR_OK, 'Foto Menu'));

        $iniSizeMsg = FileUploadHelper::getErrorMessageForCode(UPLOAD_ERR_INI_SIZE, 'Foto Menu');
        $this->assertIsString($iniSizeMsg);
        $this->assertStringContainsString('Foto Menu gagal diunggah', $iniSizeMsg);

        $noFileMsg = FileUploadHelper::getErrorMessageForCode(UPLOAD_ERR_NO_FILE, 'Foto Banner');
        $this->assertSame('Tidak ada Foto Banner yang dipilih untuk diunggah. Silakan pilih berkas terlebih dahulu.', $noFileMsg);
    }

    public function test_inspect_uploaded_file_detects_non_ok_error_codes(): void
    {
        $this->assertNull(FileUploadHelper::inspectUploadedFile(null, 'Foto'));

        $okFile = new class
        {
            public function getError(): int
            {
                return UPLOAD_ERR_OK;
            }
        };
        $this->assertNull(FileUploadHelper::inspectUploadedFile($okFile, 'Foto'));

        $failedFile = new class
        {
            public function getError(): int
            {
                return UPLOAD_ERR_PARTIAL;
            }
        };
        $message = FileUploadHelper::inspectUploadedFile($failedFile, 'Foto');
        $this->assertIsString($message);
        $this->assertStringContainsString('terunggah sebagian', $message);
    }
}
