
<?php

require_once __DIR__ . '/../Entity/Student.php';
require_once __DIR__ . '/../Common/Validation.php';
require_once __DIR__ . '/../Common/SessionManager.php';

class AuthenticationController
{
    public function register(string $email, string $password): bool
    {
        $email = trim($email);

        $validation = new Validation();

        if (!$validation->validateEmail($email) ||
            !$validation->validatePassword($password)) {
            return false;
        }

        $student = new Student();

        if ($student->findByEmail($email) !== null) {
            return false;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            return $student->save($email, $passwordHash);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }

            throw $e;
        }
    }

    public function login(string $email, string $password): bool
    {
        $email = trim($email);

        $validation = new Validation();

        if (!$validation->validateEmail($email)) {
            return false;
        }

        $student = new Student();
        $studentData = $student->findByEmail($email);

        if ($studentData === null) {
            return false;
        }

        if (!password_verify(
            $password,
            $studentData['passwordHash']
        )) {
            return false;
        }

        $session = new SessionManager();
        $session->startSession((int) $studentData['studentId']);

        return true;
    }
}
