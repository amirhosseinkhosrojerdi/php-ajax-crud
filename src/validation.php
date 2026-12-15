<?php

declare(strict_types=1);

/**
 * Check the user form.
 *
 * @return array{0: array{firstname: string, lastname: string, email: string, age: int|false}, 1: array<string, string>}
 *         clean data and errors keyed by field name
 */
function validate_user(array $input): array
{
    $data = [
        'firstname' => trim((string) ($input['firstname'] ?? '')),
        'lastname' => trim((string) ($input['lastname'] ?? '')),
        'email' => strtolower(trim((string) ($input['email'] ?? ''))),
        'age' => filter_var($input['age'] ?? '', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 120],
        ]),
    ];

    $errors = [];

    foreach (['firstname' => 'First name', 'lastname' => 'Last name'] as $field => $label) {
        if ($data[$field] === '') {
            $errors[$field] = "$label is required.";
        } elseif (mb_strlen($data[$field]) > 50) {
            $errors[$field] = "$label can be at most 50 characters.";
        }
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 120) {
        $errors['email'] = 'Enter a valid e-mail address.';
    }

    if ($data['age'] === false) {
        $errors['age'] = 'Age must be a whole number between 1 and 120.';
    }

    return [$data, $errors];
}
