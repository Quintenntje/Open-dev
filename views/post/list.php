<div class="page-header">
    <h1 class="page-title">Newest Posts</h1>
    <p class="page-subtitle">Discover and explore our latest posts</p>
</div>

<section class="container">
    <form class="filter-form" action="/posts" method="get">

        <select class="select" name="category" id="category" onchange="this.form.submit()">
            <option class="select__option" value="">Filter by category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>" <?= isset($selectedCategory) && $selectedCategory == $category->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category->name) ?>
                </option>
            <?php endforeach; ?>
        </select>

    </form>
    <?php if (!empty($list) && is_array($list)): ?>
        <div class="card__container">
            <?php foreach ($list as $post): ?>
                <div class="card">
                    <div class="card__header">
                        <div class="card__icon"></div>
                        <div class="card__content">
                            <h2 class="card__title"><?= htmlspecialchars($post->name) ?></h2>
                        </div>
                    </div>
                    <div class="card__footer">
                        <form action="/post/<?= $post->id ?>/vote" method="post" class="card__actions">
                            <input type="hidden" name="post_id" value="<?= $post->id ?>">
                            <div class="card__upvotes">
                                <button name="upvote" class="vote__btn vote__btn--up <?= $post->voted === 1 ? 'active' : '' ?>"
                                    type="submit" aria-label="Upvote">
                                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 19V6" />
                                        <path d="m5 13 7-7 7 7" />
                                    </svg>
                                </button>
                                <span class="card__upvotes-count">
                                    <?= htmlspecialchars($post->votes >= 0 ? $post->votes : 0) ?></span>
                            </div>


                            <button name="downvote" class="vote__btn vote__btn--down <?= $post->voted === -1 ? 'active' : '' ?>"
                                type="submit" aria-label="Downvote">
                                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M12 5v13" />
                                    <path d="m19 11-7 7-7-7" />
                                </svg>
                            </button>
                        </form>
                        <div class="card__stats">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z" />
                            </svg>
                            <span class="card__comments-count"><?= htmlspecialchars($post->comments_count ?? 0) ?></span>
                        </div>
                    </div>
                    <a class="card__link--full" href="post/<?= $post->id ?>"></a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state__content">
                <h3 class="empty-state__title">No posts found</h3>
                <p class="empty-state__description">We couldn't find any posts matching your filter.</p>
            </div>
        </div>
    <?php endif; ?>
</section>