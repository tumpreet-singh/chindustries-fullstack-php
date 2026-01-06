<?php include  "../components/navbar.php" ?>

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
include "connection.php";
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $comment = $_POST['comment'];

    $sql = "INSERT INTO `contactus` (`name`, `email`, `number`, `comment`, `data`) VALUES ( '$name', '$email', '$number', '$comment', current_timestamp())";
    $result = mysqli_query($conn , $sql);
    

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function

if($result){
require('../phpMailer/Exception.php');
require('../phpMailer/SMTP.php');
require('../phpMailer/PHPMailer.php');

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'ch.industries.corp@gmail.com';                    //SMTP username
    $mail->Password   = 'vtyb sbss pcqy virf';                              //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('ch.industries.corp@gmail.com', 'Mailer');
    $mail->addAddress('ch.industries.corp@gmail.com');     //Add a recipient


    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = "Query from $name";
    $mail->Body    = "Sender name: $name <br> Emaile: $email <br> Mobile No.: $number <br> Message: $comment";

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
header("Location: thank_you.php");
exit();
}
else{
  echo 'error..';
}
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      .contact-card {
        max-width: 600px;
        margin: 50px auto;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        background: #ffffff;
        padding: 30px;
      }
      .form-label {
        font-weight: 600;
        color: #333;
      }
      .form-control {
        border-radius: 8px;
        border: 1px solid #ced4da;
        transition: border-color 0.3s, box-shadow 0.3s;
      }
      .form-control:focus {
        border-color: #001e4b;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
      }
      .form-text {
        font-size: 0.875rem;
        color: #6c757d;
      }
      .btn-primary {
        width: 100%;
        padding: 12px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 8px;
        background-color: #001e4b;
        transition: all 0.3s ease;
      }
      .btn-primary:hover {
        background-color: #001e4b;
      }
      h2 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: bold;
        color:#001e4b;
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="contact-card">
        <h2>Contact Us</h2>
        <form action="contactus.php" method="POST">
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
          </div>
          <div class="mb-3">
            <label for="number" class="form-label">Mobile Number</label>
            <input type="tel" class="form-control" id="number" name="number" placeholder="Enter your mobile number" required>
          </div>
          <div class="mb-3">
            <label for="floatingTextarea" class="form-label">Message</label>
            <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea" name="comment" style="height: 120px;" required></textarea>
          </div>
          <button type="submit" name="snd" class="btn btn-primary">Submit</button>
        </form>
      </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php include "../components/footer.php"; ?>
  </body>
</html>
