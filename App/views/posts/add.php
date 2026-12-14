<?php require partials('_header.php'); ?>

<?php
$title = $title ?? '';
$body = $body ?? '';
$titleErr = $title_err ?? '';
$bodyErr = $body_err ?? '';
?>

<main class="py-4 py-lg-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-9 col-lg-7">
            <section class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <a href="<?= urlroot('posts') ?>" class="text-decoration-none small">
                            <i class="fa-solid fa-arrow-left me-2" aria-hidden="true"></i>Back to posts
                        </a>
                        <h1 class="h3 mt-3 mb-2">Create a post</h1>
                        <p class="text-body-secondary mb-0">Share something with the community.</p>
                    </div>

                    <form action="<?= urlroot('posts/add') ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf_token ?? '') ?>">

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input
                                type="text"
                                class="form-control <?= $titleErr !== '' ? 'is-invalid' : '' ?>"
                                id="title"
                                name="title"
                                value="<?= e($title) ?>"
                                maxlength="255"
                                required>
                            <?php if ($titleErr !== ''): ?>
                                <div class="invalid-feedback"><?= e($titleErr) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="body" class="form-label">Content</label>
                            <textarea
                                class="form-control <?= $bodyErr !== '' ? 'is-invalid' : '' ?>"
                                id="body"
                                name="body"
                                rows="8"
                                maxlength="5000"
                                placeholder="Write your post..."
                                required><?= e($body) ?></textarea>
                            <?php if ($bodyErr !== ''): ?>
                                <div class="invalid-feedback"><?= e($bodyErr) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?= urlroot('posts') ?>" class="btn btn-light">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Publish post
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</main>

<?php require partials('_footer.php'); ?>