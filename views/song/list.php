<h1>Songs</h1>


<?php foreach ($list as $song) : ?>
    <div class="song">
        <h2><?= htmlspecialchars($song->name) ?></h2>
        <p><?= nl2br(htmlspecialchars($song->description)) ?></p>
    </div>
<?php endforeach; ?>