<?php require partials('_header.php'); ?>

<?php
$name = $name ?? '';
$email = $email ?? '';
$nameErr = $name_err ?? '';
$emailErr = $email_err ?? '';
$passwordErr = $password_err ?? '';
$confirmPasswordErr = $confirm_password_err ?? '';
?>

<main class="register-page py-4 py-lg-5">
    <div class="row justify-content-center align-items-center">

        <div class="col-12 col-md-9 col-lg-5 col-xl-4">
            <section class="register-card">
                <div class="mb-4">
                    <h2 class="h3 mb-2">Create your account</h2>
                    <p class="text-body-secondary mb-0">It only takes a minute to get started.</p>
                </div>

                <form action="<?= urlroot('users/register') ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e($csrf_token ?? '') ?>">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control <?= $nameErr !== '' ? 'is-invalid' : '' ?>"
                            id="name"
                            name="name"
                            value="<?= e($name) ?>"
                            autocomplete="name"
                            required>
                        <?php if ($nameErr !== ''): ?>
                            <div class="invalid-feedback"><?= e($nameErr) ?></div>
                        <?php endif; ?>
                    </div>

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

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control <?= $passwordErr !== '' ? 'is-invalid' : '' ?>"
                            id="password"
                            name="password"
                            autocomplete="new-password"
                            minlength="8"
                            required>
                        <?php if ($passwordErr !== ''): ?>
                            <div class="invalid-feedback"><?= e($passwordErr) ?></div>
                        <?php endif; ?>
                        <div class="form-text">Use at least 8 characters.</div>
                    </div>

                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirm password</label>
                        <input
                            type="password"
                            class="form-control <?= $confirmPasswordErr !== '' ? 'is-invalid' : '' ?>"
                            id="confirm_password"
                            name="confirm_password"
                            autocomplete="new-password"
                            minlength="8"
                            required>
                        <?php if ($confirmPasswordErr !== ''): ?>
                            <div class="invalid-feedback"><?= e($confirmPasswordErr) ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Create account</button>
                </form>

                <p class="text-center text-body-secondary small mt-4 mb-0">
                    Already have an account?
                    <a href="<?= urlroot('users/login') ?>" class="fw-semibold">Log in</a>
                </p>
            </section>
        </div>
    </div>
</main>

<?php require partials('_footer.php'); ?>