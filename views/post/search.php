<div class="page-header pc-only">
    <?php if (!empty($search)): ?>
        <h2 class="page-title page-title--black page-title--smaller ">Search Results for: <?= htmlspecialchars($search) ?>
        </h2>
    <?php endif ?>
</div>

<section class="container">
    <div class="mobile-only">
        <form action="/search" method="get">
            <div class="input__container">
                <svg class="input__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-search-icon lucide-search">
                    <path d="m21 21-4.34-4.34" />
                    <circle cx="11" cy="11" r="8" />
                </svg>
                <label for="search" class="sr-only">Search Posts</label>
                <input class="input input--search" type="text" name="name" placeholder="Search Posts">
            </div>
        </form>
    </div>
    <?php
    if (!empty($posts) && is_array($posts)): ?>
               <div class="card__container">
            <?php foreach ($posts as $post): ?>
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
                                    <?= htmlspecialchars($post->votes) ?></span>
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
        <div class="center-content">
            <h2 class="page-title">No results found</h2>
            <p class="page-subtitle">We couldn't find any posts matching "<?= htmlspecialchars($search) ?>".</p>
        </div>

    <?php endif; ?>
</section>