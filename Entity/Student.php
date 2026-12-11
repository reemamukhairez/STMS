
<?php

require_once __DIR__ . '/../Common/DatabaseConnection.php';

class Student
{
    private int $studentId = 0;
    private string $email = '';
    private string $passwordHash = '';

    public function save(string $email, string $passwordHash): bool
    {
        $db = new DatabaseConnection();
        $connection = $db->connect();

        $sql = "INSERT INTO Students (email, passwordHash)
                VALUES (:email, :passwordHash)";

        $stmt = $connection->prepare($sql);

        $result = $stmt->execute([
            'email' => $email,
            'passwordHash' => $passwordHash
        ]);

        if ($result) {
            $this->studentId = (int) $connection->lastInsertId();
            $this->email = $email;
            $this->passwordHash = $passwordHash;
        }

        return $result;
    }

    public function findByEmail(string $email): ?array
    {
        $db = new DatabaseConnection();
        $connection = $db->connect();

        $sql = "SELECT studentId, email, passwordHash
                FROM Students
                WHERE email = :email";

        $stmt = $connection->prepare($sql);
        $stmt->execute(['email' => $email]);

        $student = $stmt->fetch();

        if (!$student) {
            return null;
        }

        $this->studentId = (int) $student['studentId'];
        $this->email = $student['email'];
        $this->passwordHash = $student['passwordHash'];

        return $student;
    }
}
