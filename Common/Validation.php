
<?php

class Validation
{
    public function validateEmail(string $email): bool
    {
        return filter_var(
            trim($email),
            FILTER_VALIDATE_EMAIL
        ) !== false;
    }

    public function validatePassword(string $password): bool
    {
        return strlen($password) >= 8;
    }
}
