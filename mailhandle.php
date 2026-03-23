<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fname   = trim($_POST['your_name']);
    // $lname   = trim($_POST['last_name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'shivasammax@gmail.com';         // Your Gmail
        $mail->Password   = 'xzmg flvn qpby bbhr';           // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('shivasammax@gmail.com', 'Website Contact Form');

        $mail->addReplyTo($email, "$fname");

        $mail->addAddress('shivasammax@gmail.com'); // Your inbox

        $mail->isHTML(false);
        $mail->Subject = "Heal Bite Cookies Customer Queries $fname";
        $mail->Body    = "Name: $fname \nEmail: $email\n\nMessage:\n$message";

        $mail->send();
        echo "<!DOCTYPE html>
<html>
<head>
<title>Success</title>
<style>
body {
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:url('img/shop.jpeg') no-repeat center center/cover;
    font-family: Arial, sans-serif;
}

.modal-box {
    background: rgba(255,255,255,0.95);
    padding:40px;
    border-radius:15px;
    text-align:center;
    width:350px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    animation: pop 0.4s ease;
}

@keyframes pop {
    from {transform: scale(0.7); opacity:0;}
    to {transform: scale(1); opacity:1;}
}

.modal-box h3 {
    margin-bottom:15px;
    color:#28a745;
}
</style>
</head>

<body>

<div class='modal-box'>
    <h3>✅ Your Query Sent Successfully!</h3>
    <p>Thank you $fname,<br>We will contact you shortly.</p>
    <p>Redirecting to homepage...</p>
</div>

<script>
setTimeout(function(){
    window.location.href = 'index.html';
}, 3000);
</script>

</body>
</html>";

    } catch (Exception $e) {
        echo "Mail Error: {$mail->ErrorInfo}";
    }
}
?>

<!-- // mail send with Excel file -->

 <?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// require 'PHPMailer/src/Exception.php';
// require 'PHPMailer/src/PHPMailer.php';
// require 'PHPMailer/src/SMTP.php';

// require 'vendor/autoload.php'; // PhpSpreadsheet

// use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// if ($_SERVER["REQUEST_METHOD"] == "POST") {

//     $fname   = trim($_POST['first_name']);
//     $lname   = trim($_POST['last_name']);
//     $email   = trim($_POST['email']);
//     $message = trim($_POST['message']);

//     // -----------------------------
//     // 1. CREATE EXCEL FILE
//     // -----------------------------
//     $spreadsheet = new Spreadsheet();
//     $sheet = $spreadsheet->getActiveSheet();

//     $sheet->setCellValue('A1', 'First Name');
//     $sheet->setCellValue('B1', 'Last Name');
//     $sheet->setCellValue('C1', 'Email');
//     $sheet->setCellValue('D1', 'Message');

//     $sheet->setCellValue('A2', $fname);
//     $sheet->setCellValue('B2', $lname);
//     $sheet->setCellValue('C2', $email);
//     $sheet->setCellValue('D2', $message);

//     $filePath = __DIR__ . "/submissions.xlsx";  // Full correct path

//     $writer = new Xlsx($spreadsheet);
//     $writer->save($filePath);

//     // -----------------------------
//     // 2. SEND EMAIL WITH ATTACHMENT
//     // -----------------------------
//     $mail = new PHPMailer(true);

//     try {

//         $mail->isSMTP();
//         $mail->Host       = 'smtp.gmail.com';
//         $mail->SMTPAuth   = true;
//         $mail->Username   = 'shivasammax@gmail.com';
//         $mail->Password   = 'xzmg flvn qpby bbhr'; // App Password
//         $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
//         $mail->Port       = 465;

//         $mail->setFrom('shivasammax@gmail.com', 'Website Contact Form');
//         $mail->addAddress('shivasammax@gmail.com');

//         // Add user email for reply
//         $mail->addReplyTo($email, "$fname $lname");

//         // Attach Excel file
//         $mail->addAttachment($filePath);

//         $mail->isHTML(false);
//         $mail->Subject = "Contact Form Submission from $fname $lname";
//         $mail->Body    = "Name: $fname $lname\nEmail: $email\n\nMessage:\n$message";

//         $mail->send();

//         echo "Mail Sent + Excel Attached Successfully.";

//     } catch (Exception $e) {
//         echo "Mail Error: {$mail->ErrorInfo}";
//     }
// }
 ?>