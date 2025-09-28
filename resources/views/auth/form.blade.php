

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{asset('assets/vendors/mdi/css/materialdesignicons.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/ti-icons/css/themify-icons.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/css/vendor.bundle.base.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/font-awesome/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stylesheet1.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stylesheet2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fontawesome-free-6.7.2-web/css/fontawesome.min.css') }}">


    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}" />
</head>

<body>

<div id="main">
        <div class="content">Team Members Form </div>
        <hr>
        <form method="post" action="{{route('auth-form-post') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-6">
                    <label for="name" class="form-label">
                        Name <span style="color: red;">*</span>
                    </label>
                    <input type="text" class="form-control" id="name" name="name" value="{{old('name')}}">
                    <span id="nameError" style="color:red; font-size:20px;"></span>
                </div>


                <div class="col-6">
                    <label for="email" class="form-label">
                        Email address
                        <span style="color: red;">*</span></label>
                    <input type="text" class="form-control" id="email_id" name="email" value="{{old('email')}}">
                    <span id="emailError" style="color:red; font-size:20px;"></span>
                </div>
                <div class="col-6">
                    <label for="password" class="form-label">
                        Password
                        <span style="color: red;">*</span></label>
                    <input type="password" class="form-control" id="password" name="password">
                    <span id="passError" style="color:red; font-size:20px;"></span>
                </div>

                <div class="col-6">
                    <label for="mobile_no" class="form-label">
                        Mobile no.<span style="color: red;">*</span></label>
                    <input type="text" class="form-control" id="mobile_no" name="mobile" value="{{old('mobile')}}">
                    <span id="mobileError" style="color:red; font-size:20px;"></span>
                </div>


                </div>
                                <div class="mt-3 d-grid gap-2">
                               <button class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn">  SIGN UP  </button>
                                </div>
                                <div class="text-center mt-4 font-weight-light"> Already have an account? <a href="{{route('auth-login')}}" class="text-primary">Login</a>
                                </div>

            </div>
        </form>
    </div>
</body>
 <script src="{{asset('assets/vendors/js/form.fuction.js')}}"></script>
</html>
<script>

 function Validname() {
        var regname = /^[a-zA-Z]+[a-zA-Z]+$/;
        var name = document.getElementById("name");
        var nameerror = document.getElementById("nameerror");

        if (!regname.test(name)) {

            nameError.textContent = " Invalid name";
            name.value = "";
            name.focus();
        } else {

            nameError.textContent = "";

        }
    }

    function Validemail() {
        var regemail = /^[a-zA-Z0-9+_.-]+@[a-zA-Z0-9.-]+\.[a-zA-z]{2,3}$/;
        // var emails = document.getElementById("email_id").value;
        var emailField = document.getElementById("email_id");
        var emailValue = emailField.value;
        var emailerror = document.getElementById("emailerror");

        if (!regemail.test(emailValue)) {

            emailError.textContent = " Invalid email address";
            emailField.value = "";
            emailField.focus();

        } else {
            emailValue.textContent = "";
            emailError.textContent = "";

        }
    }


    function Validemobileno() {
        const regpattern = /^[7-9][0-9]{9}$/;
        var mobile_no = document.getElementById("mobile_no").value;
        var mobileerror = document.getElementById("mobileError");

        if (!regpattern.test(mobile_no)) {

            mobileError.textContent = " Invalid contact no";
            mobile_no.value = "";
            mobile_no.focus();
        } else {

            mobileError.textContent = "";

        }
    }

    function Validdesignation() {
        var rdes = /^[a-zA-Z]+[a-zA-Z]+$/;
        var des = document.getElementById("designation");
        var dError = document.getElementById("dError");

        if (!rdes.test(des)) {

            des.value = "";
            des.focus();

            dError.textContent = "invalid contant";
        } else {

            dError.textContent = "";

        }
    }

    function Validpassword() {
        let passwordRegex = /^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.* ).{8,16}$/;
        let passwrd2 = document.getElementById('password');
        if (!passwordRegex.test(passwrd2)) {

            passError.textContent = "Invalid password";
            passwrd2.value = "";
            passwrd2.focus();
        } else {
            passError.textContent = ""
        }
    }
</script>