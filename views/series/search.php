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
                <label for="search" class="sr-only">Search Series</label>
                <input class="input" type="text" name="name" placeholder="Search Series">
            </div>
        </form>
    </div>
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