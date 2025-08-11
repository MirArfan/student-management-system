<?php

require_once  __DIR__ . '/../classes/User.php';

SessionManager::start();


if($_SERVER['REQUEST_METHOD']==='POST'){
    $user=new User($_POST['username'], $_POST['password']);

    if($user->authenticate()){
        header('Location: dashboard.php');
        exit;
    }
    else{
        $error="Invalid username or password";
    }

}
?>

<form method="POST">
  <input type="text" name="username" placeholder="Username"required><br><br>
  <input type="password" name="password" placeholder="Password"required><br><br>
  <button type="submit">Login</button>
  <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</form>

