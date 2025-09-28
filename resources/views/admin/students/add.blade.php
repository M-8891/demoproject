  @extends('layouts.admin')
  @section('content')
  <div class="content-wrapper">
      <div class="page-header">
          <h3 class="page-title"> Create Student </h3>
      </div>
      <div class="row">
          <div class="col-12 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body">
                      <h4 class="card-title">Create Student</h4>
                      <form class="forms-sample" action="{{route('create-students')}}" method="post" enctype="multipart/form-data">
                          @csrf
                          <div class="form-group">
                              <label>Name</label>
                              <input type="text" class="form-control" name="name" placeholder="Name" id="name1" value="{{old('name')}}" onchange="Validname()" required>
                                <span id="nameError" style="color:red; font-size:10px;"></span>
                              @if($errors->has('name'))
                              <div class="error">{{ $errors->first('name') }}</div>
                              @endif

                          </div>
                          <div class="form-group">
                              <label>Email address</label>
                              <input type="email" class="form-control" name="email" id="email_id" value="{{old('email')}}" placeholder="Email" onchange="Validemail()" required>
                               <span id="emailError" style="color:red; font-size:10px;"></span>
                              @if($errors->has('email'))
                              <div class="error">{{ $errors->first('email') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Mobile</label>
                              <input type="text" class="form-control" name="mobile"  id="mobile_no" value="{{old('mobile')}}" placeholder="Mobile"  onchange="Validemobileno()" required>
                              <span id="mobileError" style="color:red; font-size:10px;"></span>
                              @if($errors->has('mobile'))
                              <div class="error">{{ $errors->first('mobile') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label for="exampleSelectGender">Gender</label>
                              <select class="form-select" name="gender" id="exampleSelectGender">
                                  <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                  <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                              </select>
                              @if($errors->has('gender'))
                              <div class="error">{{ $errors->first('gender') }}</div>
                              @endif

                          </div>
                          <div class="form-group">
                              <label>File upload</label>
                              <input type="file" name="image" class="file-upload-default">
                              <div class="input-group col-xs-12">
                                  <input type="text" name="image" class="form-control file-upload-info" disabled placeholder="Upload Image">
                                  <span class="input-group-append">
                                      <button class="file-upload-browse btn btn-gradient-primary py-3" type="button">Upload</button>
                                  </span>
                              </div>
                              @if($errors->has('image'))
                              <div class="error">{{ $errors->first('image') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label for="exampleSelectGender">Hobbies</label><br>

                              <input type="checkbox" name="hobbies[]" id="play" value="Play"
                                  {{ in_array('Play', (array) old('hobbies', [])) ? 'checked' : '' }}>
                              <label for="play">Play</label><br>

                              <input type="checkbox" name="hobbies[]" id="read" value="Read"
                                  {{ in_array('Read', (array) old('hobbies', [])) ? 'checked' : '' }}>
                              <label for="read">Read</label><br>

                              <input type="checkbox" name="hobbies[]" id="Travel" value="Travel"
                                  {{ in_array('Travel', (array) old('hobbies', [])) ? 'checked' : '' }}>
                              <label for="Travel">Travel</label><br>

                              <input type="checkbox" name="hobbies[]" id="Cook" value="Cook"
                                  {{ in_array('Cook', (array) old('hobbies', [])) ? 'checked' : '' }}>
                              <label for="Cook">Cook</label><br>

                              @if($errors->has('hobbies'))
                              <div class="error">{{ $errors->first('hobbies') }}</div>
                              @endif
                          </div>


                          <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      </form>
                  </div>
              </div>
          </div>
      </div>
  </div>






  @endsection('content')

  <style>
      .error {
          color: red;
      }
  </style>


   <script>
    function Validname() {
        var newname = /^[a-zA-Z][a-zA-Z ]*$/;
        var nameField = document.getElementById('name1');
        var nameError = document.getElementById("nameError");

        if (!newname.test(nameField.value)) {
            nameError.textContent = "Invalid name";
            nameField.value = "";
            nameField.focus();
        } else {
            nameError.textContent = "";
        }
    }

    function Validemail() {
        var regemail = /^[a-zA-Z0-9+_.-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        var emailField = document.getElementById("email_id");
        var emailError = document.getElementById("emailError");

        if (!regemail.test(emailField.value)) {
            emailError.textContent = "Invalid email address";
            emailField.value = "";
            emailField.focus();
        } else {
            emailError.textContent = "";
        }
    }

    function Validemobileno() {
        const regpattern = /^[7-9][0-9]{9}$/;
        var mobileField = document.getElementById("mobile_no");
        var mobileError = document.getElementById("mobileError");

        if (!regpattern.test(mobileField.value)) {
            mobileError.textContent = "Invalid contact no";
            mobileField.value = "";
            mobileField.focus();
        } else {
            mobileError.textContent = "";
        }
    }
</script>
