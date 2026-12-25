<?php
declare(strict_types=1);

require_once __DIR__ . '/../dataaccess/database/DatabaseConnection.php';
require_once __DIR__ . '/../domain/entities/Priority.php';
require_once __DIR__ . '/../domain/entities/Assignment.php';
require_once __DIR__ . '/../domain/entities/ReportEvaluation.php';
require_once __DIR__ . '/../dataaccess/repositories/AssignmentRepository.php';
require_once __DIR__ . '/../dataaccess/repositories/EvaluationRepository.php';
require_once __DIR__ . '/../dataaccess/repositories/DepartmentRepository.php';
require_once __DIR__ . '/../dataaccess/repositories/EmployeeRepository.php';
require_once __DIR__ . '/../application/services/AssignmentService.php';
require_once __DIR__ . '/controllers/AssignmentController.php';

$db = DatabaseConnection::getConnection();

$assignmentRepository = new AssignmentRepository($db);
$evaluationRepository = new EvaluationRepository($db);
$employeeRepository = new EmployeeRepository($db);

$assignmentService = new AssignmentService(
    $db,
    $assignmentRepository,
    $evaluationRepository,
    $employeeRepository
);

$assignmentController = new AssignmentController(
    $assignmentService
);

$departmentRepository = new DepartmentRepository($db);
