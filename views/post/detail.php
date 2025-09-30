t<section class="container container--sm">
    <div>
        <?php if (!empty($post->featured_image)): ?>
            <img src="/uploads/<?= htmlspecialchars($post->featured_image) ?>" alt="<?= htmlspecialchars($post->name) ?>">
        <?php endif; ?>
    </div>
    <div>
        <h1 class="post-detail__title"><?= htmlspecialchars($post->name) ?></h1>
        <p class="post-detail__description"><?= nl2br(htmlspecialchars($post->description)) ?></p>
    </div>
    <div class="comments">
        <h2>Comments (<?= $totalComments ?>)</h2>
        <?php if (isset($_SESSION['user'])): ?>
            <?php if (isset($error)): ?>
                <p class="auth__error"><?= $error ?></p>
            <?php endif; ?>
            <div class="comment-form">
                <form action="/comments/create/<?= $post->id ?>" method="post">
                    <textarea class="comment-form__textarea textarea textarea--sm" name="content"
                        placeholder="Write a comment"></textarea>
                    <button class="button button--md button--primary" type="submit">Add comment</button>
                </form>
            </div>

        <?php else: ?>
            <p><a class="link" href="/login">Login</a> to add a comment</p>
        <?php endif; ?>
        <div class="comments">
            <?php if (empty($comments) || $totalComments == 0): ?>
                <div class="empty-state">
                    <div class="empty-state__content">
                        <h3 class="empty-state__title">Get the conversation started</h3>
                        <p class="empty-state__description">
                            Be the first to comment on this post.
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="comment">
                        <p><?= htmlspecialchars($comment->user_name) ?> -
                            <?= date("d M", strtotime($comment->created_at)); ?>
                        </p>

                        <p><?= htmlspecialchars($comment->content) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

    </div>
</section>