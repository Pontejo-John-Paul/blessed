<?php
include 'database.php';
header('Content-Type: application/json');
ob_clean(); // clear output buffer kung may whitespace

$response = [];

if(isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM reservations WHERE reservation_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if($stmt->execute()) {
        $response = ["status" => "success", "message" => "Deleted"];
    } else {
        $response = ["status" => "error", "message" => $conn->error];
    }

    $stmt->close();
    $conn->close();
} else {
    $response = ["status" => "error", "message" => "No ID received"];
}

echo json_encode($response);
exit;
?>
