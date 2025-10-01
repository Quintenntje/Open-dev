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
                <div class="stat-number"><?= $totalVotes ?? 0 ?></div>
                <div class="stat-label">Total Votes</div>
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
                            <div class="card">
                                <div class="card__header">
                                    <div class="card__icon"></div>
                                    <div class="card__content">
                                        <h2 class="card__title"><?= htmlspecialchars($post->name) ?></h2>
                                    </div>
                                </div>

                                <div class="card__footer">
                                    <div class="card__actions">
                                        <div class="card__upvotes">
                                            <button disabled class="vote__btn vote__btn--up" type="button" aria-label="Upvote">
                                                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 19V6" />
                                                    <path d="m5 13 7-7 7 7" />
                                                </svg>
                                            </button>
                                            <span class="card__upvotes-count">
                                                <?= htmlspecialchars($post->votes > 0 ? $post->votes : 0) ?></span>
                                        </div>

                                        <div class="card__downvotes">
                                            <button disabled class="vote__btn vote__btn--down" type="button" aria-label="Downvote">
                                                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 5v13" />
                                                    <path d="m19 11-7 7-7-7" />
                                                </svg>
                                            </button>
                                            <span class="card__downvotes-count">
                                                <?= htmlspecialchars($post->votes < 0) ?></span>
                                        </div>
                                    </div>
                                    <div class="card__stats">
                                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z" />
                                        </svg>
                                        <span
                                            class="card__comments-count"><?= htmlspecialchars($post->comments_count ?? 0) ?></span>
                                    </div>
                                </div>

                                <div class="card__edit-actions">
                                    <a href="/post/<?= $post->id ?>" class="button button--sm button--primary">View Post</a>
                                    <a href="/post/<?= $post->id ?>/edit" class="button button--sm button--primary">Edit
                                        Post</a>
                                    <a class="post-card__delete button button--sm button--outline button--outline-danger"
                                        href="/post/<?= $post->id ?>/delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-trash2-icon lucide-trash-2">
                                            <path d="M10 11v6" />
                                            <path d="M14 11v6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                            <path d="M3 6h18" />
                                            <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </a>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
</section>