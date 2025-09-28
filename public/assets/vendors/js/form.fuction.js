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
