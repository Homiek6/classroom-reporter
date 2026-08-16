<?php

require __DIR__ . '/_bootstrap.php';

Auth::requireLogin();

$db = Database::get();
$id = (int) ($_GET['id'] ?? 0);

// k detailu potrebuju i data o ucebne a uzivateli
$stmt = $db->prepare("
    SELECT
        issues.*,
        classrooms.name AS classroom_name,
        classrooms.building,
        users.name AS reporter_name
    FROM issues
    JOIN classrooms ON classrooms.id = issues.classroom_id
    JOIN users ON users.id = issues.user_id
    WHERE issues.id = :id
");

$stmt->execute(['id' => $id]);

$issue = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$issue) {
    die('Issue not found.');
}

// cizi hlaseni muze otevrit jen admin
if (!Auth::isAdmin() && $issue['user_id'] != Auth::user()['id']) {
    die('Access denied.');
}

require __DIR__ . '/_header.php';
?>

<a class="mb-5 inline-block font-semibold text-sky-600 hover:underline" href="issues.php">
    Back
</a>

<div class="mb-6 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">

    <div>
        <h1 class="text-3xl font-black">
            <?= e($issue['title']) ?>
        </h1>

        <p class="mt-1 text-slate-500">
            <?= e($issue['building']) ?> - <?= e($issue['classroom_name']) ?>
        </p>
    </div>

    <span class="w-fit rounded-full bg-slate-200 px-3 py-1 text-sm font-bold">
        <?= e(str_replace('_', ' ', $issue['status'])) ?>
    </span>
</div>

<div class="grid gap-5 lg:grid-cols-3">

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
        <h2 class="mb-4 text-xl font-bold">Description</h2>

        <p class="whitespace-pre-line text-slate-700">
            <?= e($issue['description']) ?>
        </p>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="mb-4 text-xl font-bold">Info</h2>

        <div class="space-y-3 text-sm">
            <p><b>Category:</b> <?= e($issue['category']) ?></p>
            <p><b>Reported by:</b> <?= e($issue['reporter_name']) ?></p>
            <p><b>Created:</b> <?= e($issue['created_at']) ?></p>
        </div>
    </div>

</div>

<?php require __DIR__ . '/_footer.php'; ?>
