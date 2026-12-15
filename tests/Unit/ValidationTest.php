<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ValidationTest extends TestCase
{
    private const VALID = ['firstname' => 'Sara', 'lastname' => 'Ahmadi', 'email' => 'Sara@Example.com', 'age' => '29'];

    public function test_valid_input_is_cleaned(): void
    {
        [$data, $errors] = validate_user(self::VALID + ['extra' => 'ignored']);

        $this->assertSame([], $errors);
        $this->assertSame(['firstname' => 'Sara', 'lastname' => 'Ahmadi', 'email' => 'sara@example.com', 'age' => 29], $data);
    }

    public function test_names_are_trimmed(): void
    {
        [$data] = validate_user(['firstname' => '  Sara '] + self::VALID);

        $this->assertSame('Sara', $data['firstname']);
    }

    public static function invalidInput(): array
    {
        return [
            'empty first name' => ['firstname', ''],
            'only spaces' => ['lastname', '   '],
            'name too long' => ['firstname', str_repeat('a', 51)],
            'bad e-mail' => ['email', 'not-an-email'],
            'age zero' => ['age', '0'],
            'age too high' => ['age', '121'],
            'age not a number' => ['age', 'twenty'],
            'age with decimals' => ['age', '20.5'],
        ];
    }

    #[DataProvider('invalidInput')]
    public function test_invalid_field_is_reported(string $field, string $value): void
    {
        [, $errors] = validate_user([$field => $value] + self::VALID);

        $this->assertArrayHasKey($field, $errors);
        $this->assertCount(1, $errors);
    }

    public function test_missing_fields_are_all_reported(): void
    {
        [, $errors] = validate_user([]);

        $this->assertSame(['firstname', 'lastname', 'email', 'age'], array_keys($errors));
    }

    public function test_multibyte_names_are_counted_in_characters(): void
    {
        [, $errors] = validate_user(['firstname' => str_repeat('ž', 50)] + self::VALID);

        $this->assertSame([], $errors);
    }
}
