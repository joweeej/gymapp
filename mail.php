<?php
//Importing PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Loading Composer's autoloader for PHPMailer
require 'Plugins/PHPMailervendor/autoload.php';

// Include DB connection file (your file)
include 'db_connect.php';

//Validation of email before sending
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address. Please try again.";
    exit; //Stop script if email is invalid
}

// Sanitization of inputs
$name  = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);

// Insertion of user into database
$sql = "INSERT INTO gym_members (name, email) VALUES ('$name', '$email')";
if ($conn->query($sql) === TRUE) {
    echo "New user added successfully.<br>";
} else {
    echo "Error: " . $conn->error;
}

//new PHPMailer instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;             
    $mail->isSMTP();                                   
    $mail->Host       = 'smtp.gmail.com';              
    $mail->SMTPAuth   = true;                          
    $mail->Username   = 'joy.toromo@strathmore.edu';   
    $mail->Password   = 'vrvmzlvjiknwcarq';            
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;                           

    //Recipients
    $mail->setFrom('joytoromo@gmail.com', 'FitLife Gym');
    $mail->addAddress($email, $name); // use sanitized variables

    //Content
    $mail->isHTML(true);                               
    $mail->Subject = 'Welcome to FitLife Gym!';
    $mail->Body    = "Hi <b>{$name}</b>,<br><br>Welcome to <b>FitLife Gym</b>! We’re excited to help you smash your fitness goals 💪.";
    $mail->AltBody = "Hi {$name}, Welcome to FitLife Gym! We’re excited to help you smash your fitness goals.";

    //Send the email
    $mail->send();
    echo 'Welcome email has been sent successfully!';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

// Close DB connection
$conn->close();
?>
