<div class="page-header">
    <h1 class="page-title">Series</h1>
    <p class="page-subtitle">Discover and explore our series collection</p>
</div>

<section class="container">

    <select name="category" id="category">
        <option value="">Filter by category</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category->id ?>"><?= $category->name ?></option>
        <?php endforeach; ?>
    </select>

    <div class="card__container">
        <?php foreach ($list as $series): ?>
            <div class="card">
                <div class="card__header">
                    <div class="card__icon"></div>
                    <div class="card__content">
                        <h2 class="card__title"><?= htmlspecialchars($series->name) ?></h2>
                        <p class="card__description"><?= htmlspecialchars($series->description) ?></p>
                    </div>
                </div>
                <div class="card__meta">View Details</div>
                <a class="card__link--full" href="series/<?= $series->id ?>"></a>
            </div>
        <?php endforeach; ?>
    </div>
</section>