<?php

ob_start();

session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/controllers/ReportController.php';
require_once __DIR__ . '/../dataaccess/repositories/ReportRepositoryImpl.php';
require_once __DIR__ . '/../dataaccess/repositories/KategoriaRepositoryImpl.php';

use Presentation\Controllers\ReportController;
use Application\Services\ReportService;
use Application\Services\KategoriaService;
use Application\Services\PhotoUploadService;
use DataAccess\Repositories\ReportRepositoryImpl;
use DataAccess\Repositories\KategoriaRepositoryImpl;

try {

    $citizenId = (int) ($_SESSION['citizenId'] ?? 0);

    if (
        $citizenId <= 0 &&
        PHP_SAPI === 'cli-server' &&
        in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'])
    ) {
        $citizenId = (int) getenv('M1_DEMO_CITIZEN_ID');
    }

    if ($citizenId <= 0) {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Kyçuni fillimisht.'
        ]);

        exit;
    }

    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    $reportRepository = new ReportRepositoryImpl();
    $kategoriaRepository = new KategoriaRepositoryImpl();

    $kategoriaService = new KategoriaService($kategoriaRepository);
    $photoService = new PhotoUploadService();

    $reportService = new ReportService(
        $reportRepository,
        $photoService,
        $kategoriaService
    );

    $controller = new ReportController(
        $reportService,
        $kategoriaService
    );

    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';

    // Ngarkimi i kategorive

    if ($method === 'GET' && $action === 'categories') {

        $categories = $controller->listCategories();
        $result = [];

        foreach ($categories as $category) {

            $result[] = [
                'id' => $category->getKategoriaId(),
                'emri' => $category->getEmri()
            ];
        }

        echo json_encode([
            'success' => true,
            'categories' => $result,
            'csrf_token' => $_SESSION['csrf_token']
        ]);

        exit;
    }

    // Krijimi i raportimit

    if ($method === 'POST' && $action === 'create') {

        if (!hash_equals(
            $_SESSION['csrf_token'],
            (string) ($_POST['csrf_token'] ?? '')
        )) {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'message' => 'Kërkesë e pavlefshme.'
            ]);

            exit;
        }

        $id = $controller->createReport(
            trim($_POST['titulli'] ?? ''),
            trim($_POST['description'] ?? ''),
            trim($_POST['lokacioni'] ?? ''),
            $citizenId,
            (int) ($_POST['kategoriaId'] ?? 0),
            $_FILES['photo'] ?? []
        );

        echo json_encode([
            'success' => true,
            'message' => 'Raportimi u krijua me sukses!',
            'raportiId' => $id
        ]);

        exit;
    }

    // Listimi dhe filtrimi i raportimeve

    if ($method === 'GET' && $action === 'list') {

        $kategoriaId = !empty($_GET['kategoriaId'])
            ? (int) $_GET['kategoriaId']
            : null;

        $statusi = !empty($_GET['statusi'])
            ? $_GET['statusi']
            : null;

        $raportet = $controller->filterReports(
            $citizenId,
            $kategoriaId,
            $statusi
        );

        $result = [];

        foreach ($raportet as $raporti) {

            $result[] = [
                'id' => $raporti->getRaportiId(),
                'titulli' => $raporti->getTitulli(),
                'description' => $raporti->getDescription(),
                'lokacioni' => $raporti->getLokacioni(),
                'kategoriaId' => $raporti->getKategoriaId(),
                'statusi' => $raporti->getStatusi(),
                'createdAt' => $raporti->getCreatedAt()->format('d.m.Y'),
                'hasPhoto' => $raporti->getPhoto() !== null
            ];
        }

        echo json_encode([
            'success' => true,
            'reports' => $result,
            'csrf_token' => $_SESSION['csrf_token']
        ]);

        exit;
    }

    // Modifikimi dhe fshirja e raportimeve

    if (
        $method === 'POST' &&
        in_array($action, ['edit', 'delete'], true)
    ) {

        if (!hash_equals(
            $_SESSION['csrf_token'],
            (string) ($_POST['csrf_token'] ?? '')
        )) {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'message' => 'Kërkesë e pavlefshme.'
            ]);

            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            throw new InvalidArgumentException(
                'ID e raportimit është e pavlefshme.'
            );
        }

        if ($action === 'edit') {

            $success = $controller->editReport(
                $id,
                $citizenId,
                trim($_POST['titulli'] ?? ''),
                trim($_POST['description'] ?? ''),
                trim($_POST['lokacioni'] ?? ''),
                (int) ($_POST['kategoriaId'] ?? 0)
            );

            $message = 'Raportimi u modifikua me sukses.';

        } else {

            $success = $controller->deleteReport(
                $id,
                $citizenId
            );

            $message = 'Raportimi u fshi me sukses.';
        }

        if (!$success) {
            http_response_code(409);
            $message = 'Veprimi nuk u përfundua.';
        }

        echo json_encode([
            'success' => $success,
            'message' => $message
        ]);

        exit;
    }

    // Shfaqja e fotografisë së raportimit

    if ($method === 'GET' && $action === 'photo') {

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            exit;
        }

        $raporti = $controller->viewReport($id, $citizenId);

        $fileName = $raporti->getPhoto();

        $path = $fileName !== null
            ? $photoService->getPath($fileName)
            : null;

        if ($path === null) {
            http_response_code(404);
            exit;
        }

        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($path);

        if (!in_array(
            $mimeType,
            ['image/jpeg', 'image/png', 'image/webp'],
            true
        )) {
            http_response_code(404);
            exit;
        }

        header('Content-Type: ' . $mimeType);
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');

        ob_clean();

        readfile($path);

        exit;
    }

    http_response_code(404);

    echo json_encode([
        'success' => false,
        'message' => 'Veprimi nuk ekziston.'
    ]);

} catch (InvalidArgumentException $e) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Ndodhi një gabim në server.'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
