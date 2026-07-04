<?php
// localhost:8000?name=Johnsurname=wick // query pattern
//Get Request vs post request

$errors = [];

// handle post request
if($_SERVER['REQUEST_METHOD'] === 'POST') {


//echo"<pre>";

//print_r($formData);

  
$formData =$_POST;
$name = trim($formData['fullname']);
$email = trim($formData['email']);
$password = $formData['password'];
$confirmPassword = $formData['confirmPassword'];



//Name Validation
if($name ==''){
  $errors['fullname'] = 'Name is required';
}


else if (strlen($name)<3) {
  $errors['fullname'] = 'Name must be at least 3 characters';
}


//Email Validation

if($email ==''){
  $errors['email'] = 'Email is required';
}
else if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
  $errors['email'] = 'Invalid email format';
}


//password validation
if($password ==''){
  $errors['password'] = 'Password is required'; 

}
if(strlen($password)<6){
  $errors['password'] = 'Password must be at least 6 characters';
}


// confirm password validation
if($password != $confirmPassword){
  $errors['confirmPassword'] = 'Passwords doesnot match';
}

if (empty($errors)) { 
  // form  is valid
  echo "Form submitted successfully";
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
      <form action="" method="post" name="registerform">
        <h2>create an account</h2>

        <div class="form-group">
          <label for="fullname">Name</label>
          <input type="text" class="<?= isset($errors['fullname']) ? 'error-input' : '' ?>" name="fullname" id="fullname" />
          <span class="error-text" id="fullnameErrorText">Name is required</span>
          <?php echo isset($errors['fullname']) ? $errors['fullname'] : '' ?>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="text" class="<?= isset($errors['email']) ? 'error-input' : '' ?>"   name="email" id="email" />
          <span class="error-text" id="emailErrorText"></span>
          <?php echo isset($errors['email']) ? $errors['email'] : '' ?>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" class="<?= isset($errors['password']) ? 'error-input' : '' ?>" name="password" id="password" />
          <span class="error-text" id="passwordErrorText"></span>
          <?php echo isset($errors['password']) ? $errors['password'] : '' ?>
        </div>

        <div class="form-group">
          <label for="confirmPassword">Confirm Password</label>
          <input type="password" class="<?= isset($errors['confirmPassword']) ? 'error-input' : '' ?>"  name="confirmPassword" id="confirmPassword" />
          <span class="error-text" id="confirmPasswordErrorText"></span>
          <?php echo isset($errors['confirmPassword']) ? $errors['confirmPassword'] : '' ?>
        </div>

        <button type="submit" class="btn">Register</button>
      </form>
    </div>
    <script src="script.js"></script>
  </body>
</html>
