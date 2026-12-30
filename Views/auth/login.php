
<?php
$error = $_SESSION['login_error'] ?? '';

unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | LumiLibrary</title>

    <link rel="stylesheet"
          href="<?= ASSET_URL ?>css/style.css">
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

                <span>
                    Your next favorite book is waiting for you.
                </span>
            </div>

        </div>

        <div class="book-illustration">

            <img
                src="<?= ASSET_URL ?>images/register-books.png"
                alt="LumiLibrary books"
            >

        </div>

    </section>


    <!-- RIGHT LOGIN FORM -->
    <section class="auth-form-section">

        <div class="register-card">

            <div class="form-icon">🔐</div>

            <div class="form-heading">

                <h2>Welcome back!</h2>

                <p class="form-subtitle">
                    Login to access your LumiLibrary account.
                </p>

            </div>


            <!-- ERROR MESSAGE -->
            <?php if (!empty($error)): ?>

                <div class="message error">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <!-- LOGIN FORM -->
            <form
                action="<?= BASE_URL ?>index.php?page=login-submit"
                method="POST"
            >

                <div class="form-group">

                    <label for="login">
                        Username / Email
                    </label>

                    <input
                        type="text"
                        id="login"
                        name="login"
                        placeholder="Enter username or email"
                        autocomplete="username"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <button type="submit" class="register-button">

                    Login <span>→</span>

                </button>

            </form>


            <!-- LINK TO REGISTER -->
            <div class="back-login">

                <span>Don't have an account?</span>

                <a href="<?= BASE_URL ?>index.php?page=register">
                    Register here
                </a>

            </div>

        </div>

    </section>

</div>

</body>
</html>
