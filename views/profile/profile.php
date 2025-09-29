<section class="container container--md">
    <div class="page-header">
        <h1 class="page-title page-title--smaller">My Profile</h1>
    </div>

    <div class="profile-stats">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $totalPosts ?></div>
                <div class="stat-label">Total Posts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Total Reactions</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $totalComments ?></div>
                <div class="stat-label">Total Comments</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    < 500</div>
                        <div class="stat-label">Total Views</div>
                </div>
            </div>
        </div>

        <div class="profile-posts">
            <div class="posts-header">
                <h2 class="posts-title">My Posts</h2>
                <a href="/new" class="button button--md button--primary">Create New Post</a>
            </div>

            <div class="posts-content">
                <?php if (empty($posts) || $totalPosts == 0): ?>
                    <div class="empty-state">
                        <div class="empty-state__content">
                            <h3 class="empty-state__title">No posts yet</h3>
                            <p class="empty-state__description">
                                This is where you can manage your posts, but you haven't written anything yet.
                            </p>
                            <a href="/new" class="button button--lg button--primary">Write your first post now</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="posts-grid">
                        <?php foreach ($posts as $post): ?>
                            <div class="post-card">
                                <a class="post-card__delete button button--sm button--outline button--outline-danger"
                                    href="/post/<?= $post->id ?>/delete"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-trash2-icon lucide-trash-2">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></a>
                                <h3 class="post-card__title"><?= htmlspecialchars($post->name) ?></h3>
                                <p class="post-card__description"><?= htmlspecialchars($post->description) ?></p>
                                <a href="/post/<?= $post->id ?>" class="button button--sm button--primary">View Post</a>
                                <a href="/post/<?= $post->id ?>/edit" class="button button--sm button--primary">Edit Post</a>
                            </div>

                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
</section>