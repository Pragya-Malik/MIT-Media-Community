<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Include PHPMailer files
require '../../sign-up/PHPMailer/src/PHPMailer.php';
require '../../sign-up/PHPMailer/src/SMTP.php';
require '../../sign-up/PHPMailer/src/Exception.php';

// Include database configuration
include '../config.php';

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];

    // Fetch student details
    $query = "SELECT full_name, email, student_id FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($name, $email, $student_id);
    $stmt->fetch();
    $stmt->close();

    // If no email found, return an error
    if (!$email) {
        echo "<script>
                alert('User not found!');
                window.location.href = 'index.php';
              </script>";
        exit();
    }

    // Update student status to 'approved'
    $sql = "UPDATE users SET status = 'approved' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        // Send approval email
        $mail = new PHPMailer(true);
        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mitmediacommunity@gmail.com';
            $mail->Password = 'zedx fzgx exil nlsv';  // Use App Password, NOT Gmail password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Email Content
            $mail->setFrom('mitmediacommunity@gmail.com', 'MIT Media Community');
            $mail->addAddress($email);
            $mail->Subject = 'Your Account Has Been Approved - MIT Media Community';

            // HTML Email Body
            $mail->isHTML(true);
            $mail->Body = "
                <div style='font-family: Arial, sans-serif; text-align: center; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                    <img src='https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png' alt='MIT Logo' width='100'>
                    <h2 style='color: #d32f2f;'>MIT Media Community</h2>
                    <p>Dear <strong>$full_name</strong>,</p>
                    <p>Congratulations! Your account has been successfully approved. You now have access to the MIT Media Community platform.</p>

                    <h3>Account Details:</h3>
                    <p><strong>Student ID:</strong> $student_id</p>
                    <p><strong>Registered Email:</strong> $email</p>
                    <p><strong>Login URL:</strong> <a href='https://dprdigitalinnovations.com/mit-media-community/login/' target='_blank'>Click here to login</a></p>

                    <p>Use your <strong>Student ID</strong> as your username along with your password to log in.</p>

                    <h3>What You Can Do:</h3>
                    <ul style='text-align: left; display: inline-block;'>
                        <li>Connect with classmates and faculty</li>
                        <li>Share posts, videos, and thoughts</li>
                        <li>Access study materials uploaded by teachers</li>
                        <li>Join department-based discussions</li>
                        <li>Stay updated with community events</li>
                    </ul>

                    <p>If you have any questions, feel free to reach out.</p>

                    <p style='margin-top: 20px;'><a href='https://dprdigitalinnovations.com/mit-media-community/login/' 
                    style='padding: 12px 24px; background: #3b82f6; color: #ffffff; text-decoration: none; border-radius: 5px; font-size: 16px;'>Login Now</a></p>

                    <p>Best Regards, <br><strong>Team MIT Media Community</strong></p>
                </div>
            ";

            // Send the email
            if ($mail->send()) {
                echo "<script>
                        alert('Student approved and email sent successfully!');
                        window.location.href = 'index.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Student approved, but email could not be sent. Error: " . $mail->ErrorInfo . "');
                        window.location.href = 'index.php';
                      </script>";
            }

        } catch (Exception $e) {
            echo "<script>
                    alert('Student approved, but email sending failed: " . $mail->ErrorInfo . "');
                    window.location.href = 'index.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Failed to approve student. Try again!');
                window.location.href = 'index.php';
              </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>
            alert('Invalid request!');
            window.location.href = 'index.php';
          </script>";
}
?>
