<?php

require __DIR__ . '/_bootstrap.php';

Auth::requireLogin();

$db = Database::get();
$user = Auth::user();

$status = $_GET['status'] ?? '';

$params = [];
$where = [];

// normalni uzivatel vidi jen svoje hlaseni
if (!Auth::isAdmin()) {
    $where[] = 'issues.user_id = :user_id';
    $params['user_id'] = $user['id'];
}

if (in_array($status, ['open', 'in_progress', 'resolved'])) {
    $where[] = 'issues.status = :status';
    $params['status'] = $status;
}

// potrebuju i nazev ucebny a jmeno uzivatele
$sql = "
    SELECT issues.*, classrooms.name AS classroom_name, users.name AS reporter_name
    FROM issues
    JOIN classrooms ON classrooms.id = issues.classroom_id
    JOIN users ON users.id = issues.user_id
";

// WHERE pridam jen kdyz mam nejaky filtr
if (count($where) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY issues.created_at DESC';

$stmt = $db->prepare($sql);
$stmt->execute($params);

$issues = $stmt->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/_header.php';
?>

<div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

    <div>
        <h1 class="text-3xl font-black">
            <?= Auth::isAdmin() ? 'All issues' : 'My issues' ?>
        </h1>

        <p class="mt-1 text-slate-600">
            Seznam nahlasenych problemu.
        </p>
    </div>

    <a
        class="rounded-lg bg-sky-600 px-5 py-3 font-bold text-white hover:bg-sky-700"
        href="report.php"
    >
        New report
    </a>
</div>

<form method="get" class="mb-6 max-w-xs">
    <label class="block">
        <span class="mb-2 block font-semibold">Status</span>

        <select
            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3"
            name="status"
            onchange="this.form.submit()"
        >
            <option value="">All</option>
            <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open</option>
            <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>In progress</option>
            <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
        </select>
    </label>
</form>

<div class="space-y-3">

    <?php foreach ($issues as $issue): ?>

                <a
            class="flex flex-col gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 hover:bg-slate-50 md:flex-row md:items-center md:justify-between"
            href="issue.php?id=<?= $issue['id'] ?>"
        >

            <div>
                <h2 class="font-bold">
                    <?= e($issue['title']) ?>
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    <?= e($issue['classroom_name']) ?> - <?= e($issue['category']) ?>
                </p>
            </div>

            <span class="w-fit rounded-full bg-slate-200 px-3 py-1 text-sm font-bold">
                <?= e(str_replace('_', ' ', $issue['status'])) ?>
            </span>

        </a>

    <?php endforeach; ?>

</div>

<?php require __DIR__ . '/_footer.php'; ?>
