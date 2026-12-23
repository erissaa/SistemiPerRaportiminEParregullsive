<?php

namespace DataAccess\Repositories;

require_once __DIR__ . '/AbstractRepository.php';
require_once __DIR__ . '/../../domain/repositories/UserRepository.php';
require_once __DIR__ . '/../../domain/entities/User.php';
require_once __DIR__ . '/../../domain/entities/Admin.php';
require_once __DIR__ . '/../../domain/entities/Citizen.php';

use DateTimeImmutable;
use Domain\Entities\Admin;
use Domain\Entities\Citizen;
use Domain\Entities\User;
use Domain\Repositories\UserRepository;
use RuntimeException;
use Throwable;

class UserRepositoryImpl extends AbstractRepository implements UserRepository
{
    public function saveCitizen(Citizen $citizen): int
    {
        $sql = "INSERT INTO citizen (
            citizenId, registrationDate, address
        ) VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
            registrationDate = VALUES(registrationDate),
            address = VALUES(address)";

        return $this->saveProfile(
            $citizen,
            $sql,
            [
                $citizen->getRegistrationDate()->format('Y-m-d H:i:s'),
                $citizen->getAddress()
            ]
        );
    }

    public function saveAdmin(Admin $admin): int
    {
        $sql = "INSERT INTO `admin` (
            adminId, position, employmentDate
        ) VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
            position = VALUES(position),
            employmentDate = VALUES(employmentDate)";

        return $this->saveProfile(
            $admin,
            $sql,
            [
                $admin->getPosition(),
                $admin->getEmploymentDate()->format('Y-m-d H:i:s')
            ]
        );
    }

    public function findCitizenById(int $userId): ?Citizen
    {
        $stmt = $this->connection->prepare(
            "SELECT u.userId, u.name, u.email, u.phone,
                    c.registrationDate, c.address
             FROM users u
             INNER JOIN citizen c ON c.citizenId = u.userId
             WHERE u.userId = ?"
        );
        $stmt->execute([$userId]);

        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new Citizen(
            $row['name'],
            $row['email'],
            $row['address'],
            new DateTimeImmutable($row['registrationDate']),
            $row['phone'],
            (int) $row['userId']
        );
    }

    public function findAdminById(int $userId): ?Admin
    {
        $stmt = $this->connection->prepare(
            "SELECT u.userId, u.name, u.email, u.phone,
                    a.position, a.employmentDate
             FROM users u
             INNER JOIN `admin` a ON a.adminId = u.userId
             WHERE u.userId = ?"
        );
        $stmt->execute([$userId]);

        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new Admin(
            $row['name'],
            $row['email'],
            $row['position'],
            new DateTimeImmutable($row['employmentDate']),
            $row['phone'],
            (int) $row['userId']
        );
    }

    private function saveProfile(
        User $user,
        string $profileSql,
        array $profileValues
    ): int {
        $this->connection->beginTransaction();

        try {
            $userId = $user->getUserId();

            if ($userId === null) {
                $stmt = $this->connection->prepare(
                    "INSERT INTO users (name, email, phone)
                     VALUES (?, ?, ?)"
                );
                $stmt->execute([
                    $user->getName(),
                    $user->getEmail(),
                    $user->getPhone()
                ]);
                $userId = (int) $this->connection->lastInsertId();
            } else {
                $stmt = $this->connection->prepare(
                    "UPDATE users
                     SET name = ?, email = ?, phone = ?
                     WHERE userId = ?"
                );
                $stmt->execute([
                    $user->getName(),
                    $user->getEmail(),
                    $user->getPhone(),
                    $userId
                ]);

                if ($stmt->rowCount() === 0) {
                    $stmt = $this->connection->prepare(
                        "SELECT 1 FROM users WHERE userId = ?"
                    );
                    $stmt->execute([$userId]);

                    if ($stmt->fetchColumn() === false) {
                        throw new RuntimeException(
                            'Cannot save a profile for a user that does not exist.'
                        );
                    }
                }
            }

            $stmt = $this->connection->prepare($profileSql);
            $stmt->execute(array_merge([$userId], $profileValues));
            $this->connection->commit();

            if ($user->getUserId() === null) {
                $user->setUserId($userId);
            }

            return $userId;
        } catch (Throwable $e) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }

            throw $e;
        }
    }
}
