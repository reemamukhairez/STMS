
<?php

require_once __DIR__ . '/../Controllers/AuthenticationController.php';

class RegistrationPage
{
    public function displayForm(): void
    {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Student Registration</title>
        </head>
        <body>
            <h2>Student Registration</h2>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <p style="color:red;">
                    Registration failed. Check your information
                    or use a different email.
                </p>
            <?php endif; ?>

            <form method="POST">
                <label>Email:</label>
                <input type="email" name="email" required>

                <br><br>

                <label>Password:</label>
                <input type="password" name="password"
                       minlength="8" required>

                <br><br>

                <button type="submit">Register</button>
            </form>

            <p>
                Already have an account?
                <a href="LoginPage.php">Log In</a>
            </p>
        </body>
        </html>
        <?php
    }

    public function submitRegistration(
        string $email,
        string $password
    ): bool
    {
        $controller = new AuthenticationController();

        return $controller->register($email, $password);
    }

    public function displaySuccess(): void
    {
        echo "<h2>Registration Successful!</h2>";
        echo "<p>Your account has been created.</p>";
        echo '<a href="LoginPage.php">Go to Log In</a>';
    }
}

$page = new RegistrationPage();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($page->submitRegistration($email, $password)) {
        $page->displaySuccess();
    } else {
        $page->displayForm();
    }
} else {
    $page->displayForm();
}
