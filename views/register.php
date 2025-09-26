<section class="center-content bg-gradient">
    <div class="auth__card">
        <header class="page-header page-header--spacing-sm">
            <h1 class="page-title page-title--smaller">Create an account</h1>
        </header>

        <form action="/register" method="post" class="auth__form">

            <div class="auth__fields">

                <div class="auth__field">
                    <label for="name">Full Name</label>
                    <input class="input" type="text" id="name" name="name" placeholder="John Doe" required>
                </div>
                <div class="auth__field">
                    <label for="email">Email</label>
                    <input class="input" type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="auth__field">
                    <label for="password">Password</label>
                    <input class="input" type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="button button--primary button--full">Register</button>

                <?php if (isset($error)): ?>
                    <div class="center-content">
                        <p class="auth__error"><?php echo $error; ?></p>
                    </div>
                <?php endif; ?>


                <div>
                    <p class="auth__footer">Already have an account? <a href="/login">Login</a></p>
                </div>
        </form>
    </div>
</section>