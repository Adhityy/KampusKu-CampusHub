<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "taskflow_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$action = $_GET['action'] ?? '';

// READ DATA
if ($action === 'read') {
    $result = $conn->query("SELECT * FROM team_members ORDER BY id DESC");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// CREATE DATA
if ($action === 'create') {
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $role   = $_POST['role'];
    $tasks  = intval($_POST['tasks']);
    $status = isset($_POST['status']) ? 'Active' : 'Inactive';

    $stmt = $conn->prepare("INSERT INTO team_members (name, email, role, status, tasks) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $name, $email, $role, $status, $tasks);
    $stmt->execute();

    header("Location: index.html");
    exit;
}

// UPDATE DATA
if ($action === 'update') {
    $id     = intval($_POST['id']);
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $role   = $_POST['role'];
    $tasks  = intval($_POST['tasks']);
    $status = isset($_POST['status']) ? 'Active' : 'Inactive';

    $stmt = $conn->prepare("UPDATE team_members SET name = ?, email = ?, role = ?, status = ?, tasks = ? WHERE id = ?");
    $stmt->bind_param("ssssii", $name, $email, $role, $status, $tasks, $id);
    $stmt->execute();

    header("Location: index.html");
    exit;
}

// DELETE DATA
if ($action === 'delete') {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM team_members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.html");
    exit;
}
?>