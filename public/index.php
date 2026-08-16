<?php

require __DIR__ . '/_bootstrap.php';

require __DIR__ . '/_header.php';
?>

<section class="grid gap-8 lg:grid-cols-2 lg:items-center">

    <div>
        <p class="mb-2 text-sm font-bold uppercase tracking-widest text-sky-600">
            School issue reporting
        </p>

        <h1 class="mb-5 text-4xl font-black leading-tight md:text-6xl">
            Report classroom problems
        </h1>

        <p class="max-w-2xl text-lg text-slate-600">
            Jednoducha aplikace kde muze uzivatel nahlasit problem v ucebne
            a admin pak muze menit jeho stav.
        </p>

        <div class="mt-7 flex gap-3">
            <?php if (Auth::isLogged()): ?>

                                <a class="rounded-lg bg-sky-600 px-5 py-3 font-bold text-white hover:bg-sky-700"
                   href="report.php">
                    Report issue
                </a>

                <a class="rounded-lg border border-slate-300 bg-white px-5 py-3 font-bold hover:bg-slate-50"
                   href="issues.php">
                    My issues
                </a>

            <?php else: ?>

                                <a class="rounded-lg bg-sky-600 px-5 py-3 font-bold text-white hover:bg-sky-700"
                   href="login.php">
                    Login
                </a>

            <?php endif; ?>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="mb-4 text-2xl font-bold">Demo login</h2>

        <div class="space-y-2 text-sm">
            <p><b>User:</b> student@example.com</p>
            <p><b>Password:</b> student123</p>
        </div>

        <hr class="my-5">

        <div class="space-y-2 text-sm">
            <p><b>Admin:</b> admin@example.com</p>
            <p><b>Password:</b> admin123</p>
        </div>
    </div>

</section>

<?php require __DIR__ . '/_footer.php'; ?>
