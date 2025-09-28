<div class="page-header">
    <h1 class="page-title">Newest Posts</h1>
    <p class="page-subtitle">Discover and explore our posts collection</p>
</div>

<section class="container">

    <select name="category" id="category">
        <option value="">Filter by category</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category->id ?>"><?= $category->name ?></option>
        <?php endforeach; ?>
    </select>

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
</section>