<section class="center-content bg-gradient">
    <div class="auth__card">
        <header class="page-header page-header--spacing-sm">
            <h1 class="page-title page-title--smaller">Sign in to your account</h1>
        </header>

        <form action="/login" method="post" class="auth__form">

            <div class="auth__fields">

                <div class="auth__field">
                    <label for="email">Email</label>
                    <input class="input" type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="auth__field">
                    <label for="password">Password</label>
                    <input class="input" type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="button button--primary button--full">Sign in</button>

                <?php if (isset($error)): ?>
                    <div class="center-content">
                        <p class="auth__error"><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>


                <div>
                    <p class="auth__footer">No account? <a href="/register">Create one</a></p>
                </div>
        </form>
    </div>
</section>