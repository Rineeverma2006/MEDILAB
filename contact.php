<?php
require_once __DIR__.'/includes/functions.php';
verify_csrf();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=post_str('name',100);$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$subject=post_str('subject',150);$message=post_str('message',3000);
    if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||!valid_phone($phone)||!$subject||strlen($message)<10)$error='Please complete each field with valid contact details.';
    else{$s=$pdo->prepare('INSERT INTO contact_messages(name,email,subject,message) VALUES(?,?,?,?)');$s->execute([$name,$email,$subject,$message]);flash('Thanks for reaching out. Our team will be in touch soon.');go('contact.php#contact');}
}
$page_title='Contact MediLab';require __DIR__.'/includes/header.php';
?>
<section class="page-hero"><p class="eyebrow">CONTACT MEDILAB</p><h1>Here when<br><em>you need us.</em></h1><p class="lead">Our care team can help with bookings, reports and questions about your next step.</p></section>
<section id="contact" class="section contact-layout"><div><p class="eyebrow">WE'RE HERE TO HELP</p><h2>Let's talk<br><em>health.</em></h2><p>Thoughtful answers, from a real member of our team.</p><p>☎ +91 98765 43210<br>✉ care@medilab.in<br>⌖ Bengaluru, Karnataka</p><p class="muted">Monday–Saturday · 8:00 AM–6:00 PM</p></div><div><?php if($error): ?><p class="form-error"><?=e($error)?></p><?php endif ?><form method="post" data-validate><?php csrf_field(); ?><label>Your name<input name="name" required maxlength="100" data-name></label><label>Email address<input name="email" type="email" required data-validate-email></label><label>10-digit phone<input name="phone" required data-phone></label><label>Subject<input name="subject" required maxlength="150"></label><label>Message<textarea name="message" required minlength="10" rows="5"></textarea></label><button class="button">Send message <span>↗</span></button></form></div></section>
<?php require __DIR__.'/includes/footer.php'; ?>
