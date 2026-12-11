
<?php

class SessionManager
{
    public function startSession(int $studentId): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        session_regenerate_id(true);
        $_SESSION['studentId'] = $studentId;
    }

    public function getStudentId(): int
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        return (int) ($_SESSION['studentId'] ?? 0);
    }

    public function isLoggedIn(): bool
    {
        return $this->getStudentId() > 0;
    }

    public function endSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();
    }
}
