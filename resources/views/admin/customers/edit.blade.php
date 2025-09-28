  @extends('layouts.admin')
  @section('content')
  <div class="content-wrapper">
      <div class="page-header">
          <h3 class="page-title"> Update Customer Data</h3>
      </div>
      <div class="row">
          <div class="col-12 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body">
                      <h4 class="card-title">Update Customer Data</h4>
                      <form class="forms-sample" action="{{ route('update-customers-post', ['id' => $customer->id]) }}" method="post" enctype="multipart/form-data">
                          @csrf
                          <div class="form-group">
                              <label>Name</label>
                              <input type="text" class="form-control" name="name" placeholder="Name" id="name1" value="{{$customer->name}}" onchange="Validname()" required>
                              <span id="nameError" style="color:red; font-size:10px;"></span>
                              @if($errors->has('name'))
                              <div class="error">{{ $errors->first('name') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Email address</label>
                              <input type="email" class="form-control" name="email"   id="email_id" placeholder="Email" value="{{$customer->email}}"  onchange="Validemail()" required>
                              @if($errors->has('email'))
                              <div class="error">{{ $errors->first('email') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Mobile</label>
                              <input type="text" class="form-control" name="mobile"  id="mobile_no" value="{{$customer->mobile}}" placeholder="Mobile" onchange="Validemobileno()" required>
                              @if($errors->has('mobile'))
                              <div class="error">{{ $errors->first('mobile') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Gender</label>
                              <select class="form-select" name="gender">
                                  <option value="Male" {{ $customer->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                  <option value="Female" {{ $customer->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                  @if($errors->has('gender'))
                                  <div class="error">{{ $errors->first('gender') }}</div>
                                  @endif
                              </select>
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
                             <input type="file" name="images[]" id="" multiple>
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
        dd(name1);
         var regname = /^[a-zA-Z][a-zA-Z ]*$/;
        var name = document.getElementById("name1");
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

    </script>

