<?php
//set a cookie 
session_start();
if(isset($_SESSION['islogin']) && $_SESSION['islogin'] === true){  header("Location: /home.php");

}

setcookie("email", "john@gmail.com", time() + 86400);


//$cookies = $_COOKIE;
//print_r($cookies);


 // set data to session

 $_SESSION['islogin'] = true;



 














// localhost:8000?name=John&surname=wick // query pattern
//Get Request vs post request

$errors = []; // added

  // handle post request
  if($_SERVER['REQUEST_METHOD'] === 'POST') 

  $formData =$_POST;

  $email = trim($formData['email'] ?? '');
  $password = $formData['password'] ?? '';

  //Email Validation
  if($email ==''){
    $errors['email'] = 'Email is required';
  }
  else if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Invalid email format';
  } else if (filter_var($email, array_keys($registeredUsers)) === false ) {
    $errors['email'] = 'Email not found ';
  }

  //password validation
  if($password ==''){
    $errors['password'] = 'Password is required'; 
  }
  else if(strlen($password)<6){
    $errors['password'] = 'Password must be at least 6 characters';
  }

  // form  is valid
  if(empty($errors)){
  // form is valid.Proceed wutg firm handling 
  // check password 
  if($password == $registeredUsers[$email]) {


  $_SESSION['islogin'] = true; // set session variable to indicate user is logged in
    // password is correct
    /// login
  } else {
    $errors['password'] = 'Incorrect password';
  }
  }


  ?>

  <!doctype html>
  <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>Registration form</title>
      <link rel="stylesheet" href="style.css" />
    </head>
    <body>
      <div class="container">
        <form action="" method="post" name="loginform">
          <h2> Login to your account </h2>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="text" class="<?= isset($errors['email']) ? 'error' : '' ?>"   name="email" id="email" />
            <span class="error-text" id="emailErrorText"></span>
            <?php echo isset($errors['email']) ? $errors['email'] : '' ?>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="<?= isset($errors['password']) ? 'error' : '' ?>" name="password" id="password" />
            <span class="error-text" id="passwordErrorText"></span>
            <?php echo isset($errors['password']) ? $errors['password'] : '' ?>
          </div>

          <button type="submit" class="btn">login</button>
        </form>
      </div>
      <script src="script.js"></script>
    </body>
  </html>