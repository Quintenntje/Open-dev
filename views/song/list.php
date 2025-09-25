<h1>Songs</h1>


<section class="container">
    <div class="card__container">
        <?php foreach ($list as $song): ?>
            <div class="card">
                <h2 class="card__title"><?= htmlspecialchars($song->name) ?></h2>
                <p class="card__description"><?= nl2br(htmlspecialchars($song->description)) ?></p>
                <a class="card__link--full" href="song/<?= $song->id ?>"></a>
            </div>
        <?php endforeach; ?>
    </div>
</section>