<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class TaskController extends Controller
{
 public function index()
{
    $db = Database::connect();

    $query = "SELECT
                tasks.*,
                courses.course_name
              FROM tasks
              LEFT JOIN courses
              ON tasks.course_id = courses.id
              WHERE tasks.user_id = :user_id
              ORDER BY deadline ASC";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'user_id' => $_SESSION['user']['id']
    ]);

    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $this->dashboard('tasks/index', [
        'tasks' => $tasks
    ]);
}
    public function create()
{
    $db = Database::connect();

    $query = "SELECT * FROM courses
              WHERE user_id = :user_id";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'user_id' => $_SESSION['user']['id']
    ]);

    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $this->dashboard('tasks/create', [
        'courses' => $courses
    ]);
}
   public function store()
{
    $courseId = $_POST['course_id'];

    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];

    $db = Database::connect();

    $query = "INSERT INTO tasks
              (user_id, course_id, title, description, deadline)
              VALUES
              (:user_id, :course_id, :title, :description, :deadline)";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'user_id' => $_SESSION['user']['id'],
        'course_id' => $courseId,
        'title' => $title,
        'description' => $description,
        'deadline' => $deadline
    ]);

    header('Location: /tasks');
    exit;
}
    public function edit()
{
    $id = $_GET['id'];

    $db = Database::connect();

    $query = "SELECT * FROM tasks
              WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'id' => $id
    ]);

    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    $this->dashboard('tasks/edit', [
        'task' => $task
    ]);
}
public function update()
{
    $id = $_POST['id'];

    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];

    $db = Database::connect();

    $query = "UPDATE tasks
              SET
              title = :title,
              description = :description,
              deadline = :deadline
              WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'id' => $id,
        'title' => $title,
        'description' => $description,
        'deadline' => $deadline
    ]);

    header('Location: /tasks');
    exit;
}
public function delete()
{
    $id = $_GET['id'];

    $db = Database::connect();

    $query = "DELETE FROM tasks
              WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'id' => $id
    ]);

    header('Location: /tasks');
    exit;
}
public function complete()
{
    $id = $_GET['id'];

    $db = Database::connect();

    $query = "UPDATE tasks
              SET status = 'completed'
              WHERE id = :id";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'id' => $id
    ]);

    header('Location: /tasks');
    exit;
}
}