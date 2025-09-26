<header class="header">
    <div class="container header__container">
        <div>
            <a class="brand bold-text" href="/">Series Reviewer</a>
        </div>
        <div>
            <form action="/series/search" method="get">
                <div class="input__container">
                    <svg class="input__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                        <path d="m21 21-4.34-4.34" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>
                    <label for="search" class="sr-only">Search Series</label>
                    <input class="input" type="text" name="name" placeholder="Search Series">
                </div>

            </form>
        </div>
        <nav class="nav">
            <ul class="nav__list">
                <li class="nav__item">
                    <a class="nav__item__link" href="/">Home</a>
                </li>
                <li class="nav__item">
                    <a class="nav__item__link" href="/series">Series</a>
                </li>
                <?php if (isset($_SESSION['user'])): ?>

                    <li class="nav__item__user">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-user-round-icon lucide-user-round">
                            <circle cx="12" cy="8" r="5" />
                            <path d="M20 21a8 8 0 0 0-16 0" />
                        </svg>
                        <div class="nav__item__dropdown">
                            <div class="nav__item__dropdown__item">

                                <a href="/profile" class="button button--md button--ghost button--icon"> <svg
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-user-round-icon lucide-user-round">
                                        <circle cx="12" cy="8" r="5" />
                                        <path d="M20 21a8 8 0 0 0-16 0" />
                                    </svg>Profile</a>
                            </div>
                            <div class="nav__item__dropdown__item">

                                <a href="/logout" class="button button--md button--ghost button--icon "> <svg
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-log-out-icon lucide-log-out">
                                        <path d="m16 17 5-5-5-5" />
                                        <path d="M21 12H9" />
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    </svg> Logout</a>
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

    </div>
</header>