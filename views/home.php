<section class="hero">
    <div class="container hero__container">
        <div class="hero__content">
            <h1 class="hero__title">
                Share Ideas, Build <span class="hero__highlight">Together</span>
            </h1>
            <p class="hero__description">
                Join a vibrant community of developers sharing knowledge, collaborating on projects,
                and building the future of technology together.
            </p>
            <div class="hero__actions">
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="/new" class="button button--lg button--primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14" />
                            <path d="M5 12h14" />
                        </svg>
                        Create Post
                    </a>
                    <a href="/posts" class="button button--lg button--outline">Browse Posts</a>
                <?php else: ?>
                    <a href="/register" class="button button--lg button--primary">Get Started Free</a>
                    <a href="/posts" class="button button--lg button--outline">Explore Posts</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero__stats">
            <div class="hero__stat-card">
                <div class="hero__stat-card__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </div>
                <div class="hero__stat-card__content">
                    <div class="hero__stat-card__value">Active</div>
                    <div class="hero__stat-card__label">Community</div>
                </div>
            </div>

            <div class="hero__stat-card">
                <div class="hero__stat-card__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8" />
                        <polyline points="16 6 12 2 8 6" />
                        <line x1="12" x2="12" y1="2" y2="15" />
                    </svg>
                </div>
                <div class="hero__stat-card__content">
                    <div class="hero__stat-card__value"><?= is_array($latestPosts) ? count($latestPosts) : 0 ?>+</div>
                    <div class="hero__stat-card__label">Posts</div>
                </div>
            </div>

            <div class="hero__stat-card">
                <div class="hero__stat-card__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                    </svg>
                </div>
                <div class="hero__stat-card__content">
                    <div class="hero__stat-card__value"><?= is_array($categories) ? count($categories) : 0 ?>+</div>
                    <div class="hero__stat-card__label">Topics</div>
                </div>
            </div>
        </div>
    </div>
</section>