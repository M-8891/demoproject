         <nav class="sidebar sidebar-offcanvas" id="sidebar">
             <ul class="nav">
                 <li class="nav-item nav-profile">
                     <a href="#" class="nav-link">
                         <div class="nav-profile-image">
                             <img src="{{asset('assets/images/faces/face1.jpg')}}" alt="profile" />
                             <span class="login-status online"></span>
                             <!--change to offline or busy as needed-->
                         </div>
                         <div class="nav-profile-text d-flex flex-column">
                             <span class="font-weight-bold mb-2">David Grey. H</span>
                             <span class="text-secondary text-small">Project Manager</span>
                         </div>
                         <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
                     </a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="{{route('students-view')}}" target="_blank">
                         <span class="menu-title">Students</span>
                         <i class="mdi mdi-file-document-box menu-icon"></i>
                     </a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="{{route('batches-view')}}" target="_blank">
                         <span class="menu-title">Batch</span>
                         <i class="mdi mdi-file-document-box menu-icon"></i>
                     </a>
                 </li>
                  <li class="nav-item">
                     <a class="nav-link" href="{{route('fees-view')}}" target="_blank">
                         <span class="menu-title">Course Fee</span>
                         <i class="mdi mdi-file-document-box menu-icon"></i>
                     </a>
                 </li>
                  <li class="nav-item">
                     <a class="nav-link" href="{{route('customers-view')}}" target="_blank">
                         <span class="menu-title">Customers</span>
                         <i class="mdi mdi-file-document-box menu-icon"></i>
                     </a>
                 </li>
                  <li class="nav-item">
                     <a class="nav-link" href="{{route('gallary-view')}}" target="_blank">
                         <span class="menu-title">Gallary</span>
                         <i class="mdi mdi-file-document-box menu-icon"></i>
                     </a>
                 </li>
             </ul>
         </nav>
