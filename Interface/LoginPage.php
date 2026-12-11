
<?php

require_once __DIR__ . '/../Controllers/AuthenticationController.php';

class LoginPage
{
    public function displayForm(): void
    {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Student Log In</title>
        </head>
        <body>
            <h2>Student Log In</h2>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <p style="color:red;">
                    Incorrect email or password.
                </p>
            <?php endif; ?>

            <form method="POST">
                <label>Email:</label>
                <input type="email" name="email" required>

                <br><br>

                <label>Password:</label>
                <input type="password" name="password" required>

                <br><br>

                <button type="submit">Log In</button>
            </form>

            <p>
                Don't have an account?
                <a href="RegistrationPage.php">Register</a>
            </p>
        </body>
        </html>
        <?php
    }

    public function submitLogin(
        string $email,
        string $password
    ): bool
    {
        $controller = new AuthenticationController();

        return $controller->login($email, $password);
    }
}

$page = new LoginPage();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($page->submitLogin($email, $password)) {
        header('Location: DashboardPage.php');
        exit;
    }
}

$page->displayForm();
