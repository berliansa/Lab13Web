<nav>
    <?php if (Auth::check()): ?>

        <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
        <br>

        <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
        <br>

        <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
        <br>

        <a href="/lab10_php_oop/kategori/index">Data Kategori</a>
        <br>

        <?php if (Auth::user()["role"] === "admin"): ?>
            <a href="/lab10_php_oop/admin/kelola">Kelola Admin</a>
            <br>
        <?php endif; ?>

        <a href="/lab10_php_oop/auth/logout">Logout</a>

    <?php else: ?>

        <a href="/lab10_php_oop/auth/login">Login</a>
        <br>

        <a href="/lab10_php_oop/auth/register">Registrasi</a>

    <?php endif; ?>
</nav>