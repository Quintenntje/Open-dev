<div class="page-header">
    <h1 class="page-title">Newest Posts</h1>
    <p class="page-subtitle">Discover and explore our posts collection</p>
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
                            <p class="card__description"><?= htmlspecialchars($post->description) ?></p>
                        </div>
                    </div>
                    <div class="card__meta">View Details</div>
                    <a class="card__link--full" href="posts/<?= $post->id ?>"></a>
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