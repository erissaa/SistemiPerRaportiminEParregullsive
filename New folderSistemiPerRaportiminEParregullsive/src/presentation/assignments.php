<?php
require_once __DIR__ . '/bootstrap.php';

$message = '';
$departments = $departmentRepository->getAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = $assignmentController->assignFromPost();

        $message = "Raportimi u caktua me sukses. ID: " . $id;
    } catch (Throwable $e) {
        $message = "Gabim: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Caktimi i raportimeve</title>
    <link rel="stylesheet" href="reports.css">
</head>
<body>

<div class="container">
    <h1>Caktimi i raportimeve</h1>

    <p class="message">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <form method="POST">

        <label>ID e raportimit</label>
        <input type="number" name="report_id" min="1" required>

        <label>Departamenti</label>
        <select name="department_id" required>
            <option value="">Zgjedh departamentin</option>

            <?php foreach ($departments as $department): ?>
                <option value="<?= (int)$department['department_id'] ?>">
                    <?= htmlspecialchars($department['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>ID e punonjësit</label>
        <input type="number" name="employee_id" min="1" required>

        <button type="submit">Cakto raportimin</button>

    </form>
</div>

</body>
</html>
