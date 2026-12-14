<?php require partials('_header.php'); ?>

<main class="py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <?php flash('login_success') ?>
            <?php flash('addpost_success') ?>
            <?php flash('addpost_success') ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Posts</h1>
                <a href="<?= urlroot('posts/add') ?>" class="btn btn-primary">
                    <i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Add post
                </a>
            </div>

            <?php if (!empty($posts)): ?>
                <?php foreach ($posts as $post): ?>
                    <article class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="fa-solid fa-circle-user text-primary fs-4" aria-hidden="true"></i>
                                <div>
                                    <strong><?= e($post->name ?? 'Community member') ?></strong>
                                    <div class="small text-body-secondary"><?= e($post->created_at ?? '') ?></div>
                                </div>
                            </div>

                            <p class="mb-3"><?= nl2br(e($post->body ?? '')) ?></p>

                            <a href="<?= urlroot('posts/show/' . (int) $post->id) ?>" class="btn btn-sm btn-outline-primary">
                                Show more
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center text-body-secondary py-5">
                        <i class="fa-regular fa-comments fs-2 mb-3" aria-hidden="true"></i>
                        <p class="mb-0">No posts yet.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require partials('_footer.php'); ?>