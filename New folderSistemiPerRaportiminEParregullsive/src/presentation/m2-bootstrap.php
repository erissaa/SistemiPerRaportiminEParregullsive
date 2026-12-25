<?php
declare(strict_types=1);

use DataAccess\Database\DatabaseConnection;

require_once __DIR__ . '/../dataaccess/database/DatabaseConnection.php';

require_once __DIR__ . '/../dataaccess/repositories/EvaluationRepository.php';
require_once __DIR__ . '/../dataaccess/repositories/AssignmentRepository.php';
require_once __DIR__ . '/../dataaccess/repositories/DepartmentRepository.php';
require_once __DIR__ . '/../dataaccess/repositories/EmployeeRepository.php';

require_once __DIR__ . '/../application/services/AssignmentService.php';
require_once __DIR__ . '/controllers/AssignmentController.php';

$db = DatabaseConnection::getConnection();

$evaluationRepository = new EvaluationRepository($db);
$assignmentRepository = new AssignmentRepository($db);
$departmentRepository = new DepartmentRepository($db);
$employeeRepository = new EmployeeRepository($db);

$assignmentService = new AssignmentService(
    $db,
    $evaluationRepository,
    $assignmentRepository,
    $employeeRepository
);

$assignmentController = new AssignmentController(
    $assignmentService
);
