<?php
$current_url = $_SERVER['REQUEST_URI'];
?>
<header class="header">
    <div class="container header__container">
        <div>
            <a class="brand bold-text" href="/">Open <span class="brand__highlight">Dev</span> </a>
        </div>

        <div class="header__search-desktop">
            <form action="/search" method="get">
                <div class="input__container">
                    <svg class="input__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                        <path d="m21 21-4.34-4.34" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>
                    <label for="search" class="sr-only">Search for posts</label>
                    <input class="input input--search" type="text" name="name" placeholder="Search for posts">
                </div>
            </form>
        </div>

        <nav class="nav nav--desktop">
            <ul class="nav__list">

                <li class="nav__item">
                    <a class="nav__item__link" href="/">Home</a>
                </li>
                <li class="nav__item">
                    <a class="nav__item__link" href="/posts">Discover</a>
                </li>

                <?php if (isset($_SESSION['user'])): ?>
                    <li class="nav__item">
                        <a href="/new" class="button button--md button--primary button--full">Create post</a>
                    </li>
                    <li class="nav__item__user">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-user-round-icon lucide-user-round">
                            <circle cx="12" cy="8" r="5" />
                            <path d="M20 21a8 8 0 0 0-16 0" />
                        </svg>
                        <div class="nav__item__dropdown">
                            <div class="nav__item__dropdown__item">
                                <a href="/profile" class="button button--md button--ghost button--icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round">
                                        <circle cx="12" cy="8" r="5" />
                                        <path d="M20 21a8 8 0 0 0-16 0" />
                                    </svg>Profile
                                </a>
                            </div>
                            <div class="nav__item__dropdown__item">
                                <a href="/logout" class="button button--md button--ghost button--icon ">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-log-out-icon lucide-log-out">
                                        <path d="m16 17 5-5-5-5" />
                                        <path d="M21 12H9" />
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    </svg> Logout
                                </a>
                            </div>
                        </div>

                    </li>
                <?php else: ?>
                    <li class="nav__item">
                        <a href="/login" class="button button--md button--outline">Login</a>
                    </li>
                    <li class="nav__item">
                        <a href="/register" class=" button button--md button--primary">Sign up</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="header__mobile">
            <div class="header__search-mobile">
                <a href="/search" class="search-link <?php if ($current_url == '/search') echo 'search-link--active'; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-search">
                        <path d="m21 21-4.34-4.34" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>
                </a>
            </div>

            <?php if (isset($_SESSION['user'])): ?>
                <div class="header__user-mobile">
                    <div class="nav__item__user mobile-nav-dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-user-round-icon lucide-user-round">
                            <circle cx="12" cy="8" r="5" />
                            <path d="M20 21a8 8 0 0 0-16 0" />
                        </svg>
                        <div class="nav__item__dropdown">
                            <div class="nav__item__dropdown__item">
                                <a href="/profile" class="button button--md button--ghost button--icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round">
                                        <circle cx="12" cy="8" r="5" />
                                        <path d="M20 21a8 8 0 0 0-16 0" />
                                    </svg>Profile
                                </a>
                            </div>
                            <div class="nav__item__dropdown__item">
                                <a href="/logout" class="button button--md button--ghost button--icon ">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-log-out-icon lucide-log-out">
                                        <path d="m16 17 5-5-5-5" />
                                        <path d="M21 12H9" />
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    </svg> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <button class="hamburger" aria-label="Toggle navigation menu">
                <svg class="hamburger__icon--menu" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-menu">
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
                <svg class="hamburger__icon--close" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-x">
                    <path d="m18 6-12 12" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div class="mobile-menu">
        <div class="mobile-menu__content">
            <?php if (!isset($_SESSION['user'])): ?>
                <div class="mobile-menu__auth">
                    <a href="/login" class="button button--md button--outline button--full">Login</a>
                    <a href="/register" class="button button--md button--primary button--full">Sign up</a>
                </div>
            <?php endif; ?>

            <nav class="mobile-menu__nav">
                <ul class="mobile-menu__list">
                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="mobile-menu__item">
                            <a href="/new" class="button button--md button--primary button--full">Create post</a>
                        </li>
                    <?php endif; ?>
                    <li class="mobile-menu__item">
                        <a class="mobile-menu__link" href="/">Home</a>
                    </li>
                    <li class="mobile-menu__item">
                        <a class="mobile-menu__link" href="/posts">Discover</a>
                    </li>

                </ul>
            </nav>
        </div>
    </div>
</header>