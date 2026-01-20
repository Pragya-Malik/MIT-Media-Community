<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../config.php'; // Database connection
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $full_name = $_POST['full_name'];
    $fathers_name = $_POST['fathers_name'];
    $roll_no = $_POST['roll_no'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $branch = $_POST['branch'];
    $mobile_no = $_POST['mobile_no'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $bio = $_POST['bio'];
    $status = "pending";
    $created_at = date("Y-m-d H:i:s");

    // ✅ Generate unique Student ID
    $name_parts = explode(" ", $full_name);
    $first_name = strtolower($name_parts[0]);
    $random_number = rand(100, 999);
    $student_id = $first_name . $random_number;

    // ✅ Check for duplicate entries
    $errors = [];

    // Check email
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();
    if ($check_email->num_rows > 0) {
        $errors[] = "Email ID already exists!";
    }
    $check_email->close();

    // Check roll number
    $check_roll = $conn->prepare("SELECT id FROM users WHERE roll_no = ?");
    $check_roll->bind_param("s", $roll_no);
    $check_roll->execute();
    $check_roll->store_result();
    if ($check_roll->num_rows > 0) {
        $errors[] = "Roll number already exists!";
    }
    $check_roll->close();

    // Check mobile number
    $check_mobile = $conn->prepare("SELECT id FROM users WHERE mobile_no = ?");
    $check_mobile->bind_param("s", $mobile_no);
    $check_mobile->execute();
    $check_mobile->store_result();
    if ($check_mobile->num_rows > 0) {
        $errors[] = "Mobile number already exists!";
    }
    $check_mobile->close();

    // If any error exists, stop execution
    if (!empty($errors)) {
        echo "<script>alert('" . implode("\\n", $errors) . "'); window.history.back();</script>";
        exit();
    }

    // ✅ Ensure Directories Exist
    if (!is_dir("profile")) mkdir("profile", 0777, true);
    if (!is_dir("id-card")) mkdir("id-card", 0777, true);

    // ✅ Allowed file types & size limit (2MB)
    $allowed_types = ["image/jpeg", "image/jpg", "image/png", "application/pdf"];
    $max_size = 2 * 1024 * 1024; // 2MB

    // ✅ Handling Profile Picture Upload
    $profile_pic = "";
    if (!empty($_FILES['profile_pic']['name'])) {
        $profile_pic_name = time() . "_" . basename($_FILES['profile_pic']['name']);
        $profile_pic_path = "profile/" . $profile_pic_name;
        $profile_pic_tmp = $_FILES['profile_pic']['tmp_name'];
        $profile_pic_type = $_FILES['profile_pic']['type'];
        $profile_pic_size = $_FILES['profile_pic']['size'];

        if (!in_array($profile_pic_type, $allowed_types)) {
            die("Invalid profile picture format! Only JPG, PNG, and PDF are allowed.");
        }
        if ($profile_pic_size > $max_size) {
            die("Profile picture size should be less than 2MB.");
        }
        if (move_uploaded_file($profile_pic_tmp, $profile_pic_path)) {
            $profile_pic = $profile_pic_path;
        } else {
            die("Error uploading profile picture.");
        }
    }

    // ✅ Handling College ID Card Upload
    $college_id = "";
    if (!empty($_FILES['college_id']['name'])) {
        $college_id_name = time() . "_" . basename($_FILES['college_id']['name']);
        $college_id_path = "id-card/" . $college_id_name;
        $college_id_tmp = $_FILES['college_id']['tmp_name'];
        $college_id_type = $_FILES['college_id']['type'];
        $college_id_size = $_FILES['college_id']['size'];

        if (!in_array($college_id_type, $allowed_types)) {
            die("Invalid ID card format! Only JPG, PNG, and PDF are allowed.");
        }
        if ($college_id_size > $max_size) {
            die("ID card size should be less than 2MB.");
        }
        if (move_uploaded_file($college_id_tmp, $college_id_path)) {
            $college_id = $college_id_path;
        } else {
            die("Error uploading college ID card.");
        }
    }

    // ✅ Insert Data into Database
    $sql = "INSERT INTO users (student_id, full_name, fathers_name, roll_no, course, year, branch, mobile_no, address, email, password, bio, profile_pic, college_id, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssss", $student_id, $full_name, $fathers_name, $roll_no, $course, $year, $branch, $mobile_no, $address, $email, $password, $bio, $profile_pic, $college_id, $status, $created_at);

    if ($stmt->execute()) {
        // ✅ Send Confirmation Email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Change if using another provider
            $mail->SMTPAuth = true;
            $mail->Username = 'mitmediacommunity@gmail.com'; // Replace with your email
            $mail->Password = 'zedx fzgx exil nlsv'; // Replace with your email app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender & Recipient
            $mail->setFrom('mitmediacommunity@gmail.com', 'MIT Media Community');
            $mail->addAddress($email, $full_name);

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = "Your MIT Media Community Account is Pending Approval";
            $logo_url = 'https://dprdigitalinnovations.com/mit-media-community/home/assets/logo.png'; 
           $mail->Body = "<div style='text-align: center; font-family: Arial, sans-serif;'>
                <img src='$logo_url' alt='MIT Media Community' style='width: 150px; margin-bottom: 20px;'>
                <h3>Dear $full_name,</h3>
                <p>Thank you for signing up for the <b>MIT Media Community</b>. Your account is currently <b>pending approval</b>.</p>
                <p>Once a teacher reviews and approves your registration, you will receive a confirmation email.</p>
                <p>After approval, you will be able to access the MIT Media Community and engage with fellow students and faculty members.</p>
                <p>If you have any questions, feel free to reach out.</p>
                <br>
                <p><b>Best regards,<br>Team MIT Media Community</b></p>
            </div>";

            $mail->send(); // ✅ Closing properly

        } catch (Exception $e) {
            error_log("Mail Error: " . $mail->ErrorInfo);
        }

        echo "<script>
    alert('Signup successful! Your account is pending approval by staff. Once approved, you will receive a confirmation email. Please check your inbox and spam folder for updates.');
    window.location.href = 'index.php';
    </script>";

        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
