<?php

namespace DataAccess\Repositories;

require_once __DIR__ . '/../database/DatabaseConnection.php';

use DataAccess\Database\DatabaseConnection;
use PDO;

abstract class AbstractRepository
{
    protected PDO $connection;

    public function __construct()
    {
        $this->connection = DatabaseConnection::getConnection();
    }
}