<?php require_once __DIR__.'/includes/functions.php';verify_csrf();$error='';if($_SERVER['REQUEST_METHOD']==='POST'){ $email=strtolower(trim($_POST['email']??''));$st=$pdo->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=?');$st->execute([$email]);$u=$st->fetch();if($u&&password_verify($_POST['password']??'',$u['password_hash'])){session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];if(!empty($_POST['remember'])){$token=bin2hex(random_bytes(32));$pdo->prepare('UPDATE users SET remember_hash=? WHERE id=?')->execute([hash('sha256',$token),$u['id']]);setcookie('medilab_remember',$u['id'].':'.$token,['expires'=>time()+2592000,'path'=>'/','httponly'=>true,'samesite'=>'Lax']);}$_SESSION['medilab_login_entry']=true;log_activity('signed in');flash('Welcome back, '.$u['name'].'.');go('index.php');}$error='Email or password is incorrect.';}$page_title='Sign in';require __DIR__.'/includes/header.php'; ?><section class="login-screen">
  <aside class="login-story" aria-label="MediLab patient portal">
    <a class="login-brand" href="index.php"><span class="login-brand-mark">M</span><span>MEDILAB<br><small>DIAGNOSTICS</small></span></a>
    <div class="login-editorial">
      <p class="eyebrow">A QUIETER WAY TO STAY INFORMED</p>
      <h1>Your health,<br><em>in perspective.</em></h1>
      <p>Appointments, reports and the people supporting your care, gathered in one thoughtful space.</p>
      <div class="clinical-preview" aria-label="A preview of your MediLab test dashboard">
        <div class="clinical-preview-top"><span>YOUR TEST DASHBOARD</span><span class="clinical-live"><i></i> SECURE</span></div>
        <div class="clinical-preview-result"><div class="clinical-result-icon">+</div><div><small>COMPLETE BLOOD COUNT</small><strong>Report ready</strong></div><b>↗</b></div>
        <div class="clinical-preview-bottom"><span>RESULTS, APPOINTMENTS &amp; CARE</span><span>01 / 03</span></div>
      </div>
      <div class="login-mark" aria-hidden="true">M</div>
    </div>
    <div class="login-story-foot"><span>PRIVATE BY DESIGN</span><span>CARE, MADE CLEAR · EST. 2026</span></div>
  </aside>
  <div class="login-panel">
    <p class="eyebrow">PATIENT PORTAL&nbsp; / &nbsp;01</p>
    <h2>Welcome<br><em>back.</em></h2>
    <p class="login-subtitle">Sign in to continue to your personal health space.</p>
    <?php if($error): ?><p class="form-error" role="alert"><?=e($error)?></p><?php endif ?>
    <form method="post" data-validate>
      <?php csrf_field(); ?>
      <label>Email address<input type="email" name="email" autocomplete="username" placeholder="you@example.com" required data-validate-email></label>
      <label>Password<span class="login-password"><input id="login-password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required><button class="password-toggle" type="button" data-password-toggle data-target="#login-password" aria-label="Show password">Show</button></span></label>
      <div class="login-options"><label class="check"><input type="checkbox" name="remember"> Remember me</label><span>Secure sign in</span></div>
      <button class="button login-submit" type="submit"><span>Sign in to your account</span><span aria-hidden="true">↗</span></button>
    </form>
    <p class="login-account">New to MediLab? <a href="register.php">Create an account</a></p>
    <p class="login-secure">Protected patient access &nbsp;·&nbsp; Your information stays private</p>
  </div>
</section><script>document.querySelectorAll("[data-password-toggle]").forEach(button=>button.addEventListener("click",()=>{const input=document.querySelector(button.dataset.target);if(!input)return;const reveal=input.type==="password";input.type=reveal?"text":"password";button.textContent=reveal?"Hide":"Show";button.setAttribute("aria-label",`${reveal?"Hide":"Show"} password`)}));</script><?php require __DIR__.'/includes/footer.php'; ?>
