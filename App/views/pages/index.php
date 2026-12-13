<?php require partials('_header.php'); ?>

<?php flash('login_success')  ?>

<div class="py-5 mb-4 bg-light rounded-3">
    <div class="container py-5">
        <h1 class="display-5 fw-bold"><?= e($title) ?></h1>
        <p class="col-md-8 fs-4">
            <?= e($description) ?>
        </p>
        <button class="btn btn-primary btn-lg" type="button">Example button</button>
    </div>
</div>

<?php require partials('_footer.php'); ?>