<?php
session_start();
include '../config.php';
require '../sign-up/PHPMailer/src/PHPMailer.php';
require '../sign-up/PHPMailer/src/SMTP.php';
require '../sign-up/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$senderId = $_SESSION['student_id'];
$receiverId = $_POST['receiver_id'] ?? '';

if ($senderId && $receiverId) {
    // Check if request already sent
    $check = $conn->prepare("SELECT * FROM friend_requests WHERE sender_id = ? AND receiver_id = ?");
    $check->bind_param("ss", $senderId, $receiverId);
    $check->execute();
    $checkResult = $check->get_result();

    if ($checkResult->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Request already sent"]);
        exit();
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO friend_requests (sender_id, receiver_id, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("ss", $senderId, $receiverId);

    if ($stmt->execute()) {
        // Fetch sender name
        $sender = $conn->prepare("SELECT full_name FROM users WHERE student_id = ?");
        $sender->bind_param("s", $senderId);
        $sender->execute();
        $senderResult = $sender->get_result()->fetch_assoc();
        $senderName = $senderResult['full_name'];

        // Fetch receiver email and name
        $receiver = $conn->prepare("SELECT full_name, email FROM users WHERE student_id = ?");
        $receiver->bind_param("s", $receiverId);
        $receiver->execute();
        $receiverData = $receiver->get_result()->fetch_assoc();

        $receiverEmail = $receiverData['email'];
        $receiverName = $receiverData['full_name'];

        // Send email to receiver
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mitmediacommunity@gmail.com';
            $mail->Password = 'zedx fzgx exil nlsv';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('mitmediacommunity@gmail.com', 'MIT Media Community');
            $mail->addAddress($receiverEmail, $receiverName);

            $mail->isHTML(true);
            $mail->Subject = 'New Friend Request on MIT Media Community';
            $mail->Body = <<<EOD
                        <div style="max-width: 600px; margin: auto; font-family: Arial, sans-serif; border: 1px solid #ddd; padding: 20px; border-radius: 10px; background-color: #f9f9f9;">
                            <div style="text-align: center; margin-bottom: 20px;">
                                <img src="https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png" alt="MIT Logo" style="width: 120px;">
                            </div>
                            <h2 style="color: #333;">Hello {$receiverName},</h2>
                            <p style="font-size: 16px; color: #555;">
                                You have received a <strong>friend request</strong> from <strong>{$senderName}</strong> on the <strong>MIT Media Community</strong> platform.
                            </p>
                            <p style="font-size: 16px; color: #555;">
                                Once you accept the request, you will be able to connect, view each other's posts, and collaborate inside the community.
                            </p>
                            <div style="margin: 30px 0; text-align: center;">
                                <a href="#" style="background-color: #d32f2f; color: #fff; text-decoration: none; padding: 12px 20px; border-radius: 5px; font-size: 16px;">View Friend Requests</a>
                            </div>
                            <p style="font-size: 16px; color: #555;">
                                If you have any questions, feel free to contact our support team.
                            </p>
                            <p style="font-size: 16px; font-weight: bold; color: #333;">
                                Best regards,<br>
                                <span style="color: #d32f2f;">Team MIT Media Community</span>
                            </p>
                        </div>
                        EOD;



            $mail->send();
            echo json_encode(["success" => true, "message" => "Friend request sent and email delivered"]);
        } catch (Exception $e) {
            echo json_encode(["success" => true, "message" => "Request sent but email failed: {$mail->ErrorInfo}"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Failed to send request"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Invalid data"]);
}
?>
