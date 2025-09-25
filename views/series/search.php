<div class="page-header">
    <?php if (!empty($search)): ?>
        <h2 class="page-title page-title--black page-title--smaller">Search Results for: <?= htmlspecialchars($search) ?>
        </h2>

    <?php endif ?>

</div>

<section class="container">
    <?php
    if (!empty($series) && is_array($series)): ?>
        <div class="card__container">
            <?php foreach ($series as $item): ?>
                <div class="card">
                    <div class="card__header">
                        <div class="card__icon"></div>
                        <div class="card__content">
                            <h2 class="card__title"><?= htmlspecialchars($item->name) ?></h2>
                            <p class="card__description"><?= htmlspecialchars($item->description) ?></p>
                        </div>
                    </div>
                    <div class="card__meta">View Details</div>
                    <a class="card__link--full" href="/series/<?= $item->id ?>"></a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="center-content">
            <h2 class="page-title">No results found</h2>
            <p class="page-subtitle">We couldn't find any series matching "<?= htmlspecialchars($search) ?>".</p>
        </div>

    <?php endif; ?>
</section>