
<?php

require_once __DIR__ . '/../Common/SessionManager.php';

class DashboardPage
{
    public function displayDashboard(): void
    {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Student Dashboard</title>
        </head>
        <body>
            <h2>Student Dashboard</h2>

            <h3>Welcome to STMS!</h3>

            <p>You have logged in successfully.</p>

            <p>Student Task Management System</p>
        </body>
        </html>
        <?php
    }
}

$session = new SessionManager();

if (!$session->isLoggedIn()) {
    header('Location: LoginPage.php');
    exit;
}

$page = new DashboardPage();
$page->displayDashboard();
