<?php
// Load PHPMailer classes from the Plugins folder one level up from TaskApp
require __DIR__ . '/../Plugins/PHPMailer/src/Exception.php';
require __DIR__ . '/../Plugins/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../Plugins/PHPMailer/src/SMTP.php';

// Include your database connection (no echo statements inside)
require_once __DIR__ . '/users.php';

//Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;



//Get form data
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

if (empty($name) || empty($email)) {
    echo " Name and email are required.";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo " Invalid email format: $email";
    exit;
}


//  Insert into DB
$stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $email);
$stmt->execute();
$stmt->close();


try{
// Create an instance; passing true enables exceptions
$mail = new PHPMailer(true);

    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'eunice.mungai@strathmore.edu';
    $mail->Password   = 'yhow oqda icvy sxay';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    //Recipients
    $mail->setFrom('eunice.mungai@strathmore.edu', 'Eunice Mungai');
    $mail->addAddress($email, $name);

   //Content
$mail->isHTML(true);
$mail->Subject = "Welcome to the Koshii Glam Influencer Family, $name!";

$mail->Body = '
<h2>Welcome to the Koshii Glam Influencer Family!</h2>

<p>Dear ' . htmlspecialchars($name) . ',</p>

<p>We’re absolutely <strong>elated</strong> to welcome you to the <strong>Koshii Glam Marketing Team</strong>. Your creativity and unique voice are exactly what we’ve been looking for, and we can’t wait to see the magic you’ll create with our beauty brand.</p>

<h3>✨ Perks of Joining Koshii Glam</h3>
<ul>
  <li>Exclusive access to our newest product launches before the public.</li>
  <li>Special influencer discounts and free PR packages.</li>
  <li>Opportunities to be featured on our official channels and campaigns.</li>
  <li>Invitations to VIP events, photoshoots, and brand collaborations.</li>
</ul>

<h3>📌 A Few Things We Expect From You</h3>
<ul>
  <li>Share authentic and creative content showcasing Koshii Glam products.</li>
  <li>Engage with your audience about our brand and upcoming launches.</li>
  <li>Provide honest feedback to help us improve and innovate.</li>
  <li>Maintain professionalism and align with our brand values in your posts.</li>
</ul>

<p>We’re thrilled to embark on this journey together. Welcome aboard — we’re so excited to grow with you!</p>

<p>With warmth and style,<br>
<i>The Koshii Glam Team</i></p>';

$mail->AltBody = "Welcome to the Koshii Glam Influencer Family!\n\n"
. "Dear $name,\n\n"
. "We’re elated to welcome you to our marketing team. Your creativity and voice are exactly what we’ve been looking for.\n\n"
. "Perks: early access to new products, influencer discounts & PR packages, VIP events, and brand collaborations.\n\n"
. "Expectations: share authentic content, engage your audience about Koshii Glam, give feedback, and uphold our brand values.\n\n"
. "We’re thrilled to start this journey with you!\n\n"
. "- The Koshii Glam Team";

    $mail->send();
    echo 'Message has been sent';
}catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}