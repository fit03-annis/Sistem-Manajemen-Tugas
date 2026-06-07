<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;
use DOMDocument;
use App\Services\WelearnService;
use DOMXPath;

class WeLearnController extends Controller
{
    public function index()
    {

        $db = Database::connect();

        $query = "SELECT * FROM welearn_accounts
                  WHERE user_id = :user_id";

        $stmt = $db->prepare($query);

        $stmt->execute([
            'user_id' => $_SESSION['user']['id']
        ]);

        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->dashboard('welearn/index', [
            'account' => $account
        ]);
    }

    public function connect()
    {
        $username = $_POST['welearn_username'];
        $password = $_POST['welearn_password'];

        $db = Database::connect();

        $checkQuery = "SELECT * FROM welearn_accounts
                       WHERE user_id = :user_id";

        $checkStmt = $db->prepare($checkQuery);

        $checkStmt->execute([
            'user_id' => $_SESSION['user']['id']
        ]);

        $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {

            $updateQuery = "UPDATE welearn_accounts
                            SET
                            welearn_username = :username,
                            welearn_password = :password
                            WHERE user_id = :user_id";

            $stmt = $db->prepare($updateQuery);

        } else {

            $insertQuery = "INSERT INTO welearn_accounts
                            (user_id, welearn_username, welearn_password)
                            VALUES
                            (:user_id, :username, :password)";

            $stmt = $db->prepare($insertQuery);
        }

                $stmt->execute([
            'user_id' => $_SESSION['user']['id'],
            'username' => $username,
            'password' => $password
        ]);

       
        $cookieFile = $this->loginToWeLearn();
        if (!$cookieFile) {
            die('Login WeLearn gagal');
        }

         $this->syncCourses($cookieFile);
         $this->syncTasks();

    
        header('Location: ' . BASE_URL . '/dashboard');

    
        exit;
    }

    private function loginToWeLearn()
{
    $db = Database::connect();

    $stmt = $db->prepare("
        SELECT *
        FROM welearn_accounts
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        'user_id' => $_SESSION['user']['id']
    ]);

    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$account) {
        return false;
    }

    $cookieFile =
        __DIR__ .
        '/../../storage/cookies/user_' .
        $_SESSION['user']['id'] .
        '.txt';

    // isi login cURL milik testLogin()

    return $cookieFile;
}

   public function testLogin()
{
    $db = Database::connect();

    $query = "SELECT * FROM welearn_accounts
              WHERE user_id = :user_id";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'user_id' => $_SESSION['user']['id']
    ]);

    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$account) {
        die("Akun WeLearn belum terhubung");
    }

    $username = $account['welearn_username'];
    $password = $account['welearn_password'];

    $cookieFile =
    __DIR__ .
    '/../../storage/cookies/user_' .
    $_SESSION['user']['id'] .
    '.txt';

    // ===================================
    // STEP 1
    // OPEN LOGIN PAGE
    // ===================================

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,
        'https://welearn.wicida.ac.id/login/index.php');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);

    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

    curl_setopt($ch, CURLOPT_USERAGENT,
        'Mozilla/5.0');

    $loginPage = curl_exec($ch);

    curl_close($ch);

    preg_match(
    '/name="logintoken" value="([^"]+)"/',
    $loginPage,
    $matches

    );

    $logintoken = $matches[1] ?? '';

    
    // ===================================
    // STEP 2
    // LOGIN
    // ===================================

    $postData = [
    'logintoken' => $logintoken,
    'anchor' => '',
    'username' => $username,
    'password' => $password,
    'rememberusername' => 1

    ];
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,
        'https://welearn.wicida.ac.id/login/index.php');

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_POSTFIELDS,
        http_build_query($postData));

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);

    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

    curl_setopt($ch, CURLOPT_USERAGENT,
        'Mozilla/5.0');

    $response = curl_exec($ch);

    file_put_contents(
        __DIR__ . '/../../storage/after_login.html',
        $response
    );

    if (curl_errno($ch)) {

        echo curl_error($ch);
        exit;
    }

    curl_close($ch);

    // ===================================
    // DEBUG RESPONSE
    // ===================================

    file_put_contents(
        __DIR__ . '/../../storage/response.html',
        $response
    );

    // ===================================
    // CHECK LOGIN SUCCESS
    // ===================================

    if (
        strpos($response, 'Dashboard') !== false
        ||
        strpos($response, 'courseoverview') !== false
        ||
        strpos($response, 'My courses') !== false
        ||
        strpos($response, 'Beranda') !== false
        ||
        strpos($response, 'Keluar') !== false
    ) {

        echo "LOGIN WELEARN BERHASIL 🔥";

    } else {

        echo "LOGIN GAGAL";

        echo "<hr>";

        echo "Cek file:<br>";
        echo "storage/response.html";
    }
}

public function debugSesskey()
{
    $html = file_get_contents(
        __DIR__ . '/../../storage/after_login.html'
    );

    preg_match(
        '/"sesskey":"([^"]+)"/',
        $html,
        $m
    );

    echo '<pre>';
    print_r($m);
    echo '</pre>';
}


public function syncCourses($cookieFile)
{
    $url = "https://welearn.wicida.ac.id/my/";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $html = curl_exec($ch);

    echo "URI: " . $url;
    echo "<hr>";

    var_dump($html);

    curl_close($ch);
    exit;

    if (!$html) {
        return [];
    }

    libxml_use_internal_errors(true);

    $dom = new DOMDocument();
    $dom->loadHTML($html);

    $xpath = new \DOMXPath($dom);

    $courses = [];

    // ambil semua link course
    $nodes = $xpath->query("//a[contains(@href,'/course/view.php?id=')]");

    foreach ($nodes as $node) {

        $name = trim($node->textContent);
        $href = $node->getAttribute("href");

        // ambil ID course dari URL
        preg_match('/id=([0-9]+)/', $href, $m);

        $courses[] = [
            'id' => $m[1] ?? null,
            'name' => $name,
            'url' => $href
        ];
    }

    return array_values(array_unique($courses, SORT_REGULAR));
}

public function syncTasks()
{
    $db = Database::connect();

    $query = "SELECT * FROM welearn_accounts
              WHERE user_id = :user_id";

    $stmt = $db->prepare($query);

    $stmt->execute([
        'user_id' => $_SESSION['user']['id']
    ]);

    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$account) {
        return;
    }

    $username = $account['welearn_username'];
    $password = $account['welearn_password'];

    $cookieFile =
        __DIR__ .
        '/../../storage/cookies/user_' .
        $_SESSION['user']['id'] .
        '.txt';

    // OPEN LOGIN PAGE

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,
        'https://welearn.wicida.ac.id/login/index.php');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);

    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

    curl_setopt($ch, CURLOPT_USERAGENT,
        'Mozilla/5.0');

    curl_exec($ch);

    curl_close($ch);

    // LOGIN

    $postData = [
        'anchor' => '',
        'username' => $username,
        'password' => $password,
        'rememberusername' => 1
    ];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL,
        'https://welearn.wicida.ac.id/login/index.php');

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_POSTFIELDS,
        http_build_query($postData));

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);

    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

    curl_setopt($ch, CURLOPT_USERAGENT,
        'Mozilla/5.0');

    curl_exec($ch);

    curl_close($ch);

    // AMBIL COURSE USER YANG LOGIN

    $courseQuery = "SELECT * FROM courses
                    WHERE user_id = :user_id";

    $courseStmt = $db->prepare($courseQuery);

    $courseStmt->execute([
        'user_id' => $_SESSION['user']['id']
    ]);

    $courses = $courseStmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$courses) {
        return;
    }

    foreach ($courses as $course) {

        $courseId = $course['welearn_course_id'];

        if (!$courseId) {
            continue;
        }

        $courseUrl =
            "https://welearn.wicida.ac.id/course/view.php?id="
            . $courseId;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $courseUrl);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);

        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

        curl_setopt($ch, CURLOPT_USERAGENT,
            'Mozilla/5.0');

        $html = curl_exec($ch);

        curl_close($ch);

        if (!$html) {
            continue;
        }

        preg_match_all(
            '/href="([^"]*mod\/(assign|quiz|attendance|feedback|forum)\/view\.php\?id=([0-9]+))".*?<span class="instancename">(.*?)<span/s',
            $html,
            $matches,
            PREG_SET_ORDER
        );

        if (empty($matches)) {
            continue;
        }

        foreach ($matches as $match) {

            $assignId = $match[3];

            $taskTitle = strip_tags($match[4]);

            $taskTitle = trim(
                html_entity_decode($taskTitle)
            );

            if (empty($taskTitle)) {
                continue;
            }

            $checkQuery = "SELECT id
                           FROM tasks
                           WHERE user_id = :user_id
                           AND welearn_task_id = :task_id";

            $checkStmt = $db->prepare($checkQuery);

            $checkStmt->execute([
                'user_id' => $_SESSION['user']['id'],
                'task_id' => $assignId
            ]);

            if ($checkStmt->fetch()) {
                continue;
            }

            $insertQuery = "INSERT INTO tasks
            (
                user_id,
                course_id,
                title,
                description,
                deadline,
                status,
                welearn_task_id
            )
            VALUES
            (
                :user_id,
                :course_id,
                :title,
                :description,
                :deadline,
                :status,
                :welearn_task_id
            )";

            $insertStmt = $db->prepare($insertQuery);

            $insertStmt->execute([
                'user_id' => $_SESSION['user']['id'],
                'course_id' => $course['id'],
                'title' => $taskTitle,
                'description' => 'Auto Sync WeLearn',
                'deadline' => NULL,
                'status' => 'pending',
                'welearn_task_id' => $assignId
            ]);
        }
    }

    return true;
}

private function curlPost($url, $payload, $cookieFile)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);

    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    return curl_exec($ch);
}

private function getSessKey($cookieFile)
{
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://welearn.wicida.ac.id/my/");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $html = curl_exec($ch);
    curl_close($ch);

    // pattern 1
    if (preg_match('/"sesskey":"(.*?)"/', $html, $m)) {
        return $m[1];
    }

    // pattern 2 (fallback JS variable)
    if (preg_match('/sesskey":"(.*?)"/', $html, $m)) {
        return $m[1];
    }

    // debug kalau gagal
    file_put_contents(__DIR__ . '/../../storage/sesskey_debug.html', $html);

    return null;
}

}