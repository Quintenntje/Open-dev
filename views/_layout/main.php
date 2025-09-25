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
    <header class="header">
        <div class="container header__container">
            <div>
                <a class="brand bold-text" href="/">Songs Reviewer</a>
            </div>
            <nav class="nav">
                <ul class="nav__list">
                    <li class="nav__item">
                        <a class="nav__item__link" href="/">Home</a>
                    </li>
                    <li class="nav__item">
                        <a class="nav__item__link" href="/songs">Songs</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <?= $content; ?>
    </main>

    <footer>
        &copy; <?= date('Y'); ?> - Songs Reviewer
    </footer>
</body>

</html>