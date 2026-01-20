<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complaint_id'])) {
    $complaint_id = $_POST['complaint_id'];

    $sql = "UPDATE complaints SET complaint_status = 'approved' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $complaint_id);

    if ($stmt->execute()) {
        echo "<script>alert('Complaint approved successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error approving complaint.'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='index.php';</script>";
}
?>
