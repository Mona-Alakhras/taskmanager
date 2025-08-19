<?php
session_start();
include 'config.php';

// التحقق من تسجيل الدخول (يمكنك تعديلها حسب الحاجة)
if(!isset($_SESSION['email'])){
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// جلب المهام مع اسم الموظف
$sql = "SELECT t.*, u.name AS assigned_to_name 
        FROM tasks t
        LEFT JOIN users u ON t.assigned_to = u.id";

$result = mysqli_query($conn, $sql);

$tasks = [];
while($row = mysqli_fetch_assoc($result)){
    $tasks[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'description' => $row['description'],
        'assigned_to' => $row['assigned_to'], // id الموظف
        'assigned_to_name' => $row['assigned_to_name'], // اسم الموظف
        'status' => $row['status'],
        'priority' => $row['priority'],
        'due_date' => $row['due_date']
    ];
}

echo json_encode($tasks);

