<?php
session_start();

if(isset($_POST['task']) && isset($_POST['time']) && isset($_POST['frequency'])) {

    $task = trim($_POST['task']);
    $time = trim($_POST['time']);
    $frequency = trim($_POST['frequency']);

    $conn = new mysqli('localhost', 'root', 'Root@12345', 'todo_list');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO tasks (task, time, frequency) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $task, $time, $frequency);

    if ($stmt->execute()) {

        // Console (Terminal) Log
        error_log("========== TASK ADDED ==========");
        error_log("Task      : " . $task);
        error_log("Time      : " . $time);
        error_log("Frequency : " . $frequency);
        error_log("================================");

        $_SESSION['message'] = "Task added successfully!";

    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {

    $_SESSION['message'] = "Error: Some data is missing!";

}

header("Location: index.php");
exit();
?>