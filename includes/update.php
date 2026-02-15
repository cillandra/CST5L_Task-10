<?php
require_once '../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    
    $sql = "UPDATE journal_entries SET title = ?, content = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $title, $content, $id);
    
    if ($stmt->execute()) {
        header("Location: ../task10.php?success=updated");
    } else {
        header("Location: ../task10.php?error=update_failed");
    }
    
    $stmt->close();
    $conn->close();
}
?>