<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class DashboardController extends Controller
{
    public function index()
    {
        $db = Database::connect();

        $userId = $_SESSION['user']['id'];

        // TOTAL TUGAS
        $totalQuery = "SELECT COUNT(*) as total
                       FROM tasks
                       WHERE user_id = :user_id";

        $stmt = $db->prepare($totalQuery);

        $stmt->execute([
            'user_id' => $userId
        ]);

        $totalTasks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // TUGAS SELESAI
        $completedQuery = "SELECT COUNT(*) as total
                           FROM tasks
                           WHERE user_id = :user_id
                           AND status = 'completed'";

        $stmt = $db->prepare($completedQuery);

        $stmt->execute([
            'user_id' => $userId
        ]);

        $completedTasks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // TUGAS PENDING
        $pendingQuery = "SELECT COUNT(*) as total
                         FROM tasks
                         WHERE user_id = :user_id
                         AND status = 'pending'";

        $stmt = $db->prepare($pendingQuery);

        $stmt->execute([
            'user_id' => $userId
        ]);

        $pendingTasks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // OVERDUE
        $overdueQuery = "SELECT COUNT(*) as total
                         FROM tasks
                         WHERE user_id = :user_id
                         AND status = 'pending'
                         AND deadline < NOW()";

        $stmt = $db->prepare($overdueQuery);

        $stmt->execute([
            'user_id' => $userId
        ]);

        $overdueTasks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // DEADLINE HARI INI
        $todayQuery = "SELECT COUNT(*) as total
                       FROM tasks
                       WHERE user_id = :user_id
                       AND DATE(deadline) = CURDATE()";

        $stmt = $db->prepare($todayQuery);

        $stmt->execute([
            'user_id' => $userId
        ]);

        $todayTasks = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        $this->dashboard('dashboard/index', [
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'pendingTasks' => $pendingTasks,
            'overdueTasks' => $overdueTasks,
            'todayTasks' => $todayTasks
        ]);
    }
}