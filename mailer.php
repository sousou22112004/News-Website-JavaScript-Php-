<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

require 'load_env.php';
include "connect.php";

loadEnv();

if (isset($_POST["send"])) {

    extract($_POST);
    $query="INSERT into client values (null, '$email', '$nom')";
    mysqli_query($con,$query) or die("erreur de requeste");
    header("location:index.php");



  $mail = new PHPMailer(true);

  try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = $_ENV['MAIL_HOST'];
    $mail->SMTPAuth = true;
    $mail->Username = $_ENV['MAIL_USERNAME']; 
    $mail->Password = $_ENV['MAIL_PASSWORD'];                 
    $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];
    $mail->Port = $_ENV['MAIL_PORT'];

    // Recipients
    $mail->setFrom($_POST["email"], $_POST["nom"]);
    $mail->addAddress($_ENV['MAIL_USERNAME']);
    $mail->addReplyTo($_POST["email"], $_POST["nom"]);

    $mail->isHTML(true);
    $mail->Subject = "New Contact Form Submission";
    $mail->Body = "
      <h3>New submission received:</h3>
      <p><strong>Name:</strong> {$_POST['nom']}</p>
      <p><strong>Email:</strong> {$_POST['email']}</p>
    ";

    $mail->send();

    echo "
      <script> 
        alert('Message was sent successfully!');
        document.location.href = 'index.php';
      </script>
    ";

  } catch (Exception $e) {
    echo "
      <script>
        alert('Message could not be sent. Error: {$mail->ErrorInfo}');
        document.location.href = 'index.php';
      </script>
    ";
  }
}














if (isset($_POST["submit"])) {

  
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $messagee = trim($_POST['messagee'] ?? '');

    $errors = [];

  
    if ($nom === '' || $email === '' || $phone === '' || $messagee === '') {
        $errors[] = "All fields are required.";
    }

    if (strlen($phone) > 10) {
        $errors[] = "Phone number should not exceed 10 digits.";
    }

    if (!ctype_digit($phone)) {
        $errors[] = "Phone number should contain only digits.";
    }

    if (!empty($errors)) {
        // Show alert with errors
        $errorMsg = implode("\\n", $errors);
        echo "<script>alert('$errorMsg')</script>";
        exit;
    }


    $query = "INSERT INTO contact VALUES (null, '$nom', '$email', '$phone', '$messagee')";
    mysqli_query($con, $query) or die("Erreur de requête");
    header("location:index.html");

  
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['MAIL_USERNAME'];
        $mail->Password = $_ENV['MAIL_PASSWORD'];
        $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];
        $mail->Port = $_ENV['MAIL_PORT'];

        $mail->setFrom($email, $nom);
        $mail->addAddress($_ENV['MAIL_USERNAME']);
        $mail->addReplyTo($email, $nom);

        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Submission";
        $mail->Body = "
            <h3>New submission received:</h3>
            <p><strong>Name:</strong> $nom</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Message:</strong> $messagee</p>
        ";

        $mail->send();

        echo "<script>
            alert('Message was sent successfully!');
            window.location.href = 'contact.html';
        </script>";

    } catch (Exception $e) {
        echo "<script>
            alert('Message could not be sent. Error: {$mail->ErrorInfo}');
            window.location.href = 'contact.html';
        </script>";
    }
}
?>


