<?php

require __DIR__ . '/_bootstrap.php';

Auth::requireLogin();

$db = Database::get();

// ucebny nacitam do selectu
$classrooms = $db
    ->query('SELECT * FROM classrooms ORDER BY building, name')
    ->fetchAll(PDO::FETCH_ASSOC);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $classroomId = (int) ($_POST['classroom_id'] ?? 0);
    $category = $_POST['category'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

        if (!$classroomId || $category === '' || $title === '' || $description === '') {
        $error = 'Fill in all fields.';
    }

    else {

        // hodnoty do SQL posilam pres prepared statement
        $stmt = $db->prepare("
            INSERT INTO issues
            (user_id, classroom_id, title, description, category, status)
            VALUES
            (:user_id, :classroom_id, :title, :description, :category, 'open')
        ");

        $stmt->execute([
            'user_id' => Auth::user()['id'],
            'classroom_id' => $classroomId,
            'title' => $title,
            'description' => $description,
            'category' => $category
        ]);

                redirect('issues.php');
    }
}

require __DIR__ . '/_header.php';
?>

<div class="mx-auto max-w-2xl">

    <div class="mb-6">
        <h1 class="text-3xl font-black">Report issue</h1>
        <p class="mt-1 text-slate-600">
            Vyber ucebnu a napis co je za problem.
        </p>
    </div>

    <?php if ($error): ?>
        <div class="mb-5 rounded-lg bg-red-100 px-4 py-3 text-red-700">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

        <label class="block">
            <span class="mb-2 block font-semibold">Classroom</span>

            <select
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3"
                name="classroom_id"
                required
            >
                <option value="">Select classroom</option>

                <?php foreach ($classrooms as $classroom): ?>
                    <option value="<?= $classroom['id'] ?>">
                        <?= e($classroom['building'] . ' - ' . $classroom['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="block">
            <span class="mb-2 block font-semibold">Category</span>

            <select
                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3"
                name="category"
                required
            >
                <option value="">Select category</option>
                <option value="equipment">Equipment</option>
                <option value="furniture">Furniture</option>
                <option value="network">Network</option>
                <option value="cleanliness">Cleanliness</option>
                <option value="other">Other</option>
            </select>
        </label>

        <label class="block">
            <span class="mb-2 block font-semibold">Title</span>

            <input
                class="w-full rounded-lg border border-slate-300 px-4 py-3"
                type="text"
                name="title"
                required
            >
        </label>

        <label class="block">
            <span class="mb-2 block font-semibold">Description</span>

            <textarea
                class="w-full rounded-lg border border-slate-300 px-4 py-3"
                name="description"
                rows="6"
                required
            ></textarea>
        </label>

        <button
            class="rounded-lg bg-sky-600 px-5 py-3 font-bold text-white hover:bg-sky-700"
            type="submit"
        >
            Send report
        </button>

    </form>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
