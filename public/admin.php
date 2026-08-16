<?php

require __DIR__ . '/_bootstrap.php';

Auth::requireAdmin();

$db = Database::get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $issueId = (int) ($_POST['issue_id'] ?? 0);
    $status = $_POST['status'] ?? '';

        if (in_array($status, ['open', 'in_progress', 'resolved'])) {

        $stmt = $db->prepare("
            UPDATE issues
            SET status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            'status' => $status,
            'id' => $issueId
        ]);
    }

    // po zmene stavu presmeruju zpet, aby se POST neopakoval
    redirect('admin.php');
}

// admin nema filtr podle user_id a vidi vsechno
$issues = $db->query("
    SELECT
        issues.*,
        classrooms.name AS classroom_name,
        users.name AS reporter_name
    FROM issues
    JOIN classrooms ON classrooms.id = issues.classroom_id
    JOIN users ON users.id = issues.user_id
    ORDER BY issues.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/_header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-black">Admin</h1>

    <p class="mt-1 text-slate-600">
        Tady se da menit stav nahlasenych problemu.
    </p>
</div>

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

    <table class="min-w-full text-left text-sm">

        <thead class="bg-slate-50">
            <tr>
                <th class="px-5 py-4">Issue</th>
                <th class="px-5 py-4">Classroom</th>
                <th class="px-5 py-4">User</th>
                <th class="px-5 py-4">Status</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-200">

            <?php foreach ($issues as $issue): ?>

                <tr>
                    <td class="px-5 py-4">
                        <a class="font-semibold text-sky-700 hover:underline"
                           href="issue.php?id=<?= $issue['id'] ?>">
                            <?= e($issue['title']) ?>
                        </a>
                    </td>

                    <td class="px-5 py-4">
                        <?= e($issue['classroom_name']) ?>
                    </td>

                    <td class="px-5 py-4">
                        <?= e($issue['reporter_name']) ?>
                    </td>

                    <td class="px-5 py-4">

                                                <form method="post" class="flex items-center gap-2">

                            <input
                                type="hidden"
                                name="issue_id"
                                value="<?= $issue['id'] ?>"
                            >

                            <select
                                class="rounded-lg border border-slate-300 bg-white px-3 py-2"
                                name="status"
                            >
                                <option value="open" <?= $issue['status'] === 'open' ? 'selected' : '' ?>>
                                    Open
                                </option>

                                <option value="in_progress" <?= $issue['status'] === 'in_progress' ? 'selected' : '' ?>>
                                    In progress
                                </option>

                                <option value="resolved" <?= $issue['status'] === 'resolved' ? 'selected' : '' ?>>
                                    Resolved
                                </option>
                            </select>

                            <button
                                class="rounded-lg bg-slate-900 px-3 py-2 font-bold text-white hover:bg-slate-700"
                                type="submit"
                            >
                                Save
                            </button>

                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
