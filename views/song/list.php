<div class="page-header">
    <h1 class="page-title">Songs</h1>
    <p class="page-subtitle">Discover and explore our music collection</p>
</div>

<section class="container">
    <div class="card__container">
        <?php foreach ($list as $song): ?>
            <div class="card">
                <div class="card__header">
                    <div class="card__icon"></div>
                    <div class="card__content">
                        <h2 class="card__title"><?= htmlspecialchars($song->name) ?></h2>
                        <p class="card__description"><?= htmlspecialchars($song->description) ?></p>
                    </div>
                </div>
                <div class="card__meta">View Details</div>
                <a class="card__link--full" href="song/<?= $song->id ?>"></a>
            </div>
        <?php endforeach; ?>
    </div>
</section>