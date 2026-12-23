<?php

namespace Domain\Repositories;

require_once __DIR__ . '/../entities/User.php';
require_once __DIR__ . '/../entities/Admin.php';
require_once __DIR__ . '/../entities/Citizen.php';

use Domain\Entities\Admin;
use Domain\Entities\Citizen;

interface UserRepository
{
    public function saveCitizen(Citizen $citizen): int;

    public function saveAdmin(Admin $admin): int;

    public function findCitizenById(int $userId): ?Citizen;

    public function findAdminById(int $userId): ?Admin;
}
