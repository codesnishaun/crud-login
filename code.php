<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$dbName = "laboratory6";

$conn = new mysqli($host, $user, $pass, $dbName);

if ($conn->connect_error){
    die("Database connection failed" . $conn->connect_error);
}

function flash(string $type, string $text){
    $_SESSION['flash'] = [
        'type' => $type,
        'text' => $text
    ];
}

function redirect_home(){
    header("location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    exit("Invalid access. Open <a href='index.php'>index.php</a>");
}

$action = $_POST['action'];

if ($action === '') {
    flash('err', 'No action provided');
    redirect_home();
}

if ($action === 'register') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($username === '' || $password === '') {
        flash('err', 'Registration failed: username and password are required.');
        redirect_home();
    }

    if (strlen($username) < 3) {
        flash('err', 'Registration Failed: username must be at least 3 characters.');
        redirect_home();
    }

    if (strlen($password) < 6) {
        flash('err', 'Registration Failed: username must be at least 6 characters.');
        redirect_home();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, pass) VALUES (?, ?)");
    
    if (!$stmt) {
        flash('err', 'Registration Failed: Database error');
        redirect_home();
    }

    $stmt->bind_param('ss', $username, $hash);

    if ($stmt->execute()) {
        flash('ok', 'Registration Successful! You can now log in.');
    } else {
        flash('err', 'Registration failed: username may already exist.');
    }
    $stmt->close();
    redirect_home();


}

if ($action === 'login') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === ''){
        flash('err', 'Login failed: username and password are required.');
        redirect_home();
    }
    $stmt = $conn->prepare("SELECT id, username, pass FROM users WHERE username = ? LIMIT 1");

    if(!$stmt) {
        flash('err', 'Login failed: database error.');
        redirect_home();
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()) {
        if(password_verify($password, $row['pass'])){
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => (int) $row['id'],
                'username' => $row['username']
            ];

            flash('ok', 'Login Successful!');
        } else {
            flash('err', 'Login failed: invalid username or password.');
        }
    } else {
        flash('err', 'Login failed: invalid username or password.');
    }
    $stmt->close();
    redirect_home();
}

?>

