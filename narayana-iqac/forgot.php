<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="assets/css/login.css" rel="stylesheet">
    
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 login-left">
           
                <div class="login-bg">
                    <p>Connect Anytime, Anywhere - The World at Your Fingertips</p>
                  
                </div>
              
        </div>
        <div class="col-md-6">
             <div class="login-right forgot">
                <div class="logo">
                    <img src="assets/img/Logo.svg" class="img-fluid">
                </div>
                
                <div class="login-form">
                    
                    <div class="form">
                        <form class="forgot-validation">
                            <div class="mb-3">
                                <input type="email" placeholder="Name@company.com" id="loginUsername" class="form-control is-invalid" required>
                                    <div id="validationServerUsernameFeedback" class="invalid-feedback">
                                        Please Enter valid a Username.
                                     </div>
                            </div>
                             
                            
                            <div class="mb-3">
                                
                                <button class="btn btn-black" type="submit" >Sign In</button>
                            </div>
                            
                        </form>
                    </div>
                </div>
                <div class="login-footer">
                    <p>© 2024. All Rights Reserved. FirewallX Pvt. Ltd.</p>
                </div>
             </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> 
<script>
    // Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  var forms = document.querySelectorAll('.forgot-validation')

  // Loop over them and prevent submission
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }

        form.classList.add('was-validated')
      }, false)
    })
})()
</script>
</body>
</html>