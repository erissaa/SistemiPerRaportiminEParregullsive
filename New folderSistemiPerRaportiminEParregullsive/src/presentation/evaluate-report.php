<?php
require_once __DIR__ . '/bootstrap.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $assignmentController->evaluateFromPost();
        $message = "Raportimi u vlerësua me sukses!";
    } catch (Throwable $e) {
        $message = "Gabim: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Vlerësimi i raportimeve</title>
    <link rel="stylesheet" href="reports.css">
</head>
<body>

<div class="container">
    <h1>Vlerësimi i raportimeve</h1>

    <p class="message">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <form method="POST">
        <label>ID e raportimit</label>
        <input type="number" name="report_id" min="1" required>

        <label>Vendimi</label>
        <select name="decision" required>
            <option value="Approved">Aprovo</option>
            <option value="Rejected">Refuzo</option>
        </select>

        <label>Prioriteti</label>
        <select name="priority" required>
            <option value="Low">I ulët</option>
            <option value="Medium">Mesatar</option>
            <option value="High">I lartë</option>
            <option value="Critical">Kritik</option>
        </select>

        <label>Arsyeja (e detyrueshme për refuzim)</label>
        <textarea name="reason"></textarea>

        <button type="submit">Ruaj vlerësimin</button>
    </form>
</div>

</body>
</html>
