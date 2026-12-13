<?php require partials('_header.php'); ?>

<?php
$email = $email ?? '';
$emailErr = $email_err ?? '';
$passwordErr = $password_err ?? '';
$loginErr = $login_err ?? '';
?>

<main class="register-page py-4 py-lg-5">
    <div class="row justify-content-center align-items-center">
        <div class="col-12 col-md-9 col-lg-5 col-xl-4">
            <section class="register-card">
                <div class="mb-4">
                    <?php flash('register_success') ?>
                    <?php if ($loginErr !== ''): ?>
                        <div class="alert theme-danger" role="alert">
                            <?= e($loginErr) ?>
                        </div>
                    <?php endif; ?>
                    <h2 class="h3 mb-2">Log in to your account</h2>
                    <p class="text-body-secondary mb-0">Enter your details to continue.</p>
                </div>

                <form action="<?= urlroot('users/login') ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf_token ?? '') ?>">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input
                            type="email"
                            class="form-control <?= $emailErr !== '' ? 'is-invalid' : '' ?>"
                            id="email"
                            name="email"
                            value="<?= e($email) ?>"
                            autocomplete="email"
                            required>
                        <?php if ($emailErr !== ''): ?>
                            <div class="invalid-feedback"><?= e($emailErr) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control <?= $passwordErr !== '' ? 'is-invalid' : '' ?>"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required>
                        <?php if ($passwordErr !== ''): ?>
                            <div class="invalid-feedback"><?= e($passwordErr) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Log in</button>
                </form>

                <p class="text-center text-body-secondary small mt-4 mb-0">
                    New to SharePosts?
                    <a href="<?= urlroot('users/register') ?>" class="fw-semibold">Create an account</a>
                </p>
            </section>
        </div>
    </div>
</main>

<?php require partials('_footer.php'); ?>