<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://api.fontshare.com/v2/css?f[]=plein@700&f[]=switzer@400&display=swap" rel="stylesheet" />
    <title><?= ($title ?? '') . ' ' . $_ENV['SITE_NAME'] ?></title>
    <link rel="stylesheet" href="/css/main.css?v=<?php if ($_ENV['DEV_MODE'] == "true") {
        echo time();
    }
    ; ?>">
</head>

<body>

    <?php include __DIR__ . '/../partials/nav.php'; ?>

    <main>
        <?= $content; ?>
    </main>

    <footer class="footer">
        &copy; <?= date('Y'); ?> - Series Reviewer
    </footer>

    <script type="module" src="/js/main.js?v=<?php if ($_ENV['DEV_MODE'] == "true") {
        echo time();
    }
    ; ?>"></script>
</body>

</html>