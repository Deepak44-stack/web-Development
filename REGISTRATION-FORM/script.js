const registerform = document.forms.registerform;
const fullNameElement = registerform.fullname;
const emailElement = registerform.email;
const passwordElement = registerform.password;
const confirmPasswordElement = registerform.confirmPassword;
registerform.addEventListener("submit", function (event) {
  event.preventDefault();

  constisvalid = true;

  function showError(elementName, errorMsg) {
    const errorElement = document.getElementById(elementName + "ErrorText");
    const element = registerform[elementName];
    element.classList.add("error-input");
    errorElement.innerText = errorMsg;
    isvalid = false;
  }

  //Name valdiation
  if (fullNameElement.value.trim() === "") {
    showError("fullName", "Full name is required");
  }

  // email validation
  if (/^\w+@\w+\.\w{2,3}$/.test(emailElement.value) === false) {
    showError("email", "Please enter a valid email address");
  }

  //password validation
  if (passwordElement.value.length < 6) {
    showError("password", "Password must be at least 6 characters long");
  }

  //confirm password validation
  if (confirmPasswordElement.value !== passwordElement.value) {
    showError("confirmPassword", "Passwords do not match");
  }

  if (isvalid) {
    regisrationForm.submit();
  }
});
