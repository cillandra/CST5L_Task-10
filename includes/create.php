<?php
require_once '../config/connection.php';

if($_SERVER['REQUEST_METHOD']== 'POST'){
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);

    $sql = "INSERT INTO journal_entries(title, content) VALUES(?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $content);

    if($stmt->execute()){
        header("Location: ../task10.php?success=created");
    }else{
        header("Location: ../task10.php?error=create_failed");
    }

    $stmt->close();
    $conn->close();
}