console.log("test");
var password = document.getElementById("password")
  , passwordConfirmation = document.getElementById("passwordConfirmation");

function validatePassword(){
  if(password.value != passwordConfirmation.value) {
    passwordConfirmation.setCustomValidity("Passwords Don't Match");
  } else {
    passwordConfirmation.setCustomValidity('');
  }
}

password.onchange = validatePassword;
passwordConfirmation.onkeyup = validatePassword;

const errmsg = "Error while creating account | Account with this email already exists";
