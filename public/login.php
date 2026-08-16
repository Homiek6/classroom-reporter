<?php

require __DIR__ . '/_bootstrap.php';

if (Auth::isLogged()) {
    redirect('issues.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
        $error = 'Fill in email and password.';
    }

        elseif (Auth::login($email, $password)) {
        redirect('issues.php');
    }

        else {
        $error = 'Wrong email or password.';
    }
}

require __DIR__ . '/_header.php';
?>

<div class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

    <h1 class="mb-6 text-3xl font-black">Login</h1>

    <?php if ($error): ?>
                <div class="mb-5 rounded-lg bg-red-100 px-4 py-3 text-red-700">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="space-y-5">

        <label class="block">
            <span class="mb-2 block font-semibold">Email</span>

            <input
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-sky-500"
                type="email"
                name="email"
                required
            >
        </label>

        <label class="block">
            <span class="mb-2 block font-semibold">Password</span>

            <input
                class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-sky-500"
                type="password"
                name="password"
                required
            >
        </label>

        <button
            class="w-full rounded-lg bg-sky-600 px-4 py-3 font-bold text-white hover:bg-sky-700"
            type="submit"
        >
            Login
        </button>

    </form>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
