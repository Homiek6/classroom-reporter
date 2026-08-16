<?php
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classroom Reporter</title>

    <!-- tailwind pres CDN, abych nemusel resit npm ani build -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-100 text-slate-900">

<header class="bg-slate-900 text-white shadow">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
        <a class="text-xl font-bold" href="index.php">
            Classroom Reporter
        </a>

        <nav class="flex items-center gap-4 text-sm">
            <?php if ($user): ?>

                                <a class="hover:text-sky-300" href="issues.php">Issues</a>
                <a class="hover:text-sky-300" href="report.php">Report issue</a>

                <?php if (Auth::isAdmin()): ?>
                                        <a class="hover:text-sky-300" href="admin.php">Admin</a>
                <?php endif; ?>

                <span class="rounded-full bg-slate-700 px-3 py-1">
                    <?= e($user['name']) ?>
                </span>

                <a class="hover:text-red-300" href="logout.php">Logout</a>

            <?php else: ?>

                                <a class="hover:text-sky-300" href="login.php">Login</a>

            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="mx-auto max-w-6xl px-4 py-10">
