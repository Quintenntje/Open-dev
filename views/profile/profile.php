<section class="container container--md">
    <div class="page-header">
        <h1 class="page-title page-title--smaller">My Profile</h1>
    </div>

    <div class="profile-stats">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Total Posts</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">Total Reactions</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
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
                <?php if (empty($posts)): ?>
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

                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
</section>