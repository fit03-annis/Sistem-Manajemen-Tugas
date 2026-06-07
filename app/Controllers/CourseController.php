<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class CourseController extends Controller
{
    public function index()
    {
        $db = Database::connect();

        $query = "SELECT * FROM courses
                  WHERE user_id = :user_id";

        $stmt = $db->prepare($query);

        $stmt->execute([
            'user_id' => $_SESSION['user']['id']
        ]);

        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->dashboard('courses/index', [
            'courses' => $courses
        ]);
    }

    public function create()
    {
        $this->dashboard('courses/create');
    }

    public function store()
    {
        $courseName = $_POST['course_name'];
        $lecturerName = $_POST['lecturer_name'];

        $db = Database::connect();

        $query = "INSERT INTO courses
                  (user_id, course_name, lecturer_name)
                  VALUES
                  (:user_id, :course_name, :lecturer_name)";

        $stmt = $db->prepare($query);

        $stmt->execute([
            'user_id' => $_SESSION['user']['id'],
            'course_name' => $courseName,
            'lecturer_name' => $lecturerName
        ]);

        header('Location: /courses');
        exit;
    }
    

}