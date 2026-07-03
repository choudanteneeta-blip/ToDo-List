<?php
session_start();

if (
    isset($_POST['id']) &&
    isset($_POST['task']) &&
    isset($_POST['time']) &&
    isset($_POST['frequency'])
) {

    $id = $_POST['id'];
    $task = trim($_POST['task']);
    $time = trim($_POST['time']);
    $frequency = trim($_POST['frequency']);

    // Time ko MySQL TIME format me convert karo
    $timestamp = strtotime($time);

    if ($timestamp === false) {
        echo "Invalid time format";
        exit();
    }

    $time = date("H:i:s", $timestamp);

    $conn = new mysqli('localhost', 'root', 'Root@12345', 'todo_list');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("UPDATE tasks SET task=?, time=?, frequency=? WHERE id=?");
    $stmt->bind_param("sssi", $task, $time, $frequency, $id);

    if ($stmt->execute()) {
        echo "Task updated successfully";
    } else {
        echo "Error updating task: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Missing required data";
}
?>