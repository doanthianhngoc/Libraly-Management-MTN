
<?php
$error = $_SESSION['register_error'] ?? '';
$success = $_SESSION['register_success'] ?? '';

unset($_SESSION['register_error']);
unset($_SESSION['register_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | LumiLibrary</title>

    <link rel="stylesheet" href="<?= ASSET_URL ?>css/style.css">
</head>

<body class="auth-page">

<div class="auth-container">

    <!-- LEFT INTRODUCTION -->
    <section class="auth-intro">

        <div class="intro-content">

            <div class="brand">
                <div class="brand-icon">📖</div>
                <span>LumiLibrary</span>
            </div>

            <p class="intro-label">
                THE MODERN LIBRARY WORKSPACE
            </p>

            <h1>
                Good stories.<br>
                Better connected.
            </h1>

            <p class="intro-description">
                One welcoming space to discover books, grow
                your collection, and connect with readers.
            </p>

            <div class="intro-note">
                <span class="note-icon">✦</span>
                <span>Your next favorite book is waiting for you.</span>
            </div>

        </div>

        <!-- LOCAL IMAGE -->
        <div class="book-illustration">
            <img
                src="<?= ASSET_URL ?>images/register-books.png"
                alt="LumiLibrary books illustration"
            >
        </div>

    </section>

    <!-- RIGHT REGISTER FORM -->
    <section class="auth-form-section">

        <div class="register-card">

            <div class="form-icon">♙</div>

            <div class="form-heading">
                <h2>Sign up for membership</h2>

                <p class="form-subtitle">
                    Join LumiLibrary to discover and borrow books.
                </p>
            </div>

            <!-- ERROR MESSAGE -->
            <?php if (!empty($error)): ?>
                <div class="message error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- SUCCESS MESSAGE -->
            <?php if (!empty($success)): ?>
                <div class="message success">
                    <strong>Registration successful!</strong>

                    <p><?= htmlspecialchars($success) ?></p>

                    <a href="<?= BASE_URL ?>index.php?page=login">
                        Login now →
                    </a>
                </div>
            <?php endif; ?>

            <form
                action="<?= BASE_URL ?>index.php?page=register-submit"
                method="POST"
            >

                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter username"
                        minlength="3"
                        maxlength="50"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Gmail / Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        maxlength="100"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        minlength="6"
                        maxlength="255"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="register-button">
                    Register <span>→</span>
                </button>

            </form>

            <div class="back-login">
                <span>Already have an account?</span>

                <a href="<?= BASE_URL ?>index.php?page=login">
                    Login here
                </a>
            </div>

        </div>

    </section>

</div>

</body>
</html>
