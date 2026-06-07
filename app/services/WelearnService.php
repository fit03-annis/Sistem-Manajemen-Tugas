<?php

namespace App\Services;

use App\Core\Database;
use PDO;

class WeLearnService
{
    public function syncTasks($userId)
    {
        $db = Database::connect();

        // AMBIL AKUN WELEARN
        $query = "SELECT * FROM welearn_accounts
                  WHERE user_id = :user_id";

        $stmt = $db->prepare($query);

        $stmt->execute([
            'user_id' => $userId
        ]);

        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account) {
            return "Akun WeLearn belum terhubung";
        }

        // ==========================
        // SIMULASI DATA WELEARN
        // ==========================

        $dummyTasks = [
            [
                'title' => 'Tugas Web Programming',
                'deadline' => date('Y-m-d H:i:s', strtotime('+2 days'))
            ],
            [
                'title' => 'Quiz Basis Data',
                'deadline' => date('Y-m-d H:i:s', strtotime('+1 day'))
            ]
        ];

        foreach ($dummyTasks as $task) {

            // CEK DUPLIKAT
            $checkQuery = "SELECT * FROM tasks
                           WHERE user_id = :user_id
                           AND title = :title";

            $checkStmt = $db->prepare($checkQuery);

            $checkStmt->execute([
                'user_id' => $userId,
                'title' => $task['title']
            ]);

            $exists = $checkStmt->fetch();

            if ($exists) continue;

            // AMBIL COURSE RANDOM
            $courseQuery = "SELECT id FROM courses
                            WHERE user_id = :user_id
                            LIMIT 1";

            $courseStmt = $db->prepare($courseQuery);

            $courseStmt->execute([
                'user_id' => $userId
            ]);

            $course = $courseStmt->fetch();

            if (!$course) continue;

            // INSERT TASK
            $insertQuery = "INSERT INTO tasks
                (user_id, course_id, title, deadline, status)
                VALUES
                (:user_id, :course_id, :title, :deadline, 'pending')";

            $insertStmt = $db->prepare($insertQuery);

            $insertStmt->execute([
                'user_id' => $userId,
                'course_id' => $course['id'],
                'title' => $task['title'],
                'deadline' => $task['deadline']
            ]);
        }

        return "Sync berhasil!";
    }
}