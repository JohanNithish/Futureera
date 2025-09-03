
   <header class="main-header">
            <a href="home.php" class="logo">
               <!-- Logo -->
               <span class="logo-mini">
               <img src="assets/dist/img/Our/logo.png" alt="">
              <strong>Future Era</strong>
               </span>
               <span class="logo-lg" style="color:#289004;">
               <img src="assets/dist/img/Our/logo.png" alt="Future Era"  title="Future Era">
              
               </span>
            </a>
            <!-- Header Navbar -->
            <nav class="navbar navbar-static-top">
               <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                  <!-- Sidebar toggle button-->
                  <span class="sr-only">Toggle navigation</span>
                  <span class="pe-7s-angle-left-circle"></span>
               </a>


               <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                  <!-- Sidebar toggle button-->
                 <span class="user-title-head"><? if($_SESSION['user_type'] == '1'){ echo "Sales"; } elseif($_SESSION['user_type'] == '2'){ echo "Service"; } elseif($_SESSION['user_type'] == '3'){ echo "Sales & Service"; } elseif($_SESSION['user_type'] == '4'){ echo "Sales Admin"; } elseif($_SESSION['user_type'] == '5'){ echo "Service Admin"; } elseif($_SESSION['user_type'] == '6'){ echo "Sales & Service Admin"; }?></span>
               </a>
              
             <div class="navbar-custom-menu">
                  <ul class="nav navbar-nav">
                     <!-- Orders -->
                    
                     <!-- Messages -->
                     
                     <!-- Notifications -->
                     
                     <!-- Tasks -->
                     
                     <!-- Help -->
                     <? if($_SESSION['user_type'] == 1  || $_SESSION['user_type'] == '2' || $_SESSION['user_type'] == '3' || $_SESSION['user_type'] == '4' || $_SESSION['user_type'] == '5' || $_SESSION['user_type'] == '6')  { ?>
                     <li class="dropdown dropdown-help ">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown"><strong class="color-fff user-title-head"> Hi - <?=$_SESSION['emp_name'];?></strong>
                        <i class="fa fa-angle-double-down"></i></a>
                        <ul class="dropdown-menu" >
                           <li>

                              
                              <a href="change-password.php">

                              <i class="hvr-buzz-out fa fa-key"></i> Change Password</a>
                           </li>
                           <li><a href="logout.php"><i class="hvr-buzz-out fa fa-sign-out"></i> Logout</a></li>
                           
                        </ul>
                     </li><? } ?>
<? if($_SESSION['user_type'] == '0')  { ?>
 <li class="dropdown dropdown-help ">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown"><strong class="color-fff user-title-head"> Hi - <?if($_SESSION['user_type'] == '0'){ echo " Super Admin"; } ?></strong>
                        <i class="fa fa-angle-double-down"></i></a>
                        <ul class="dropdown-menu" >
                           <li>

                              
                              <a href="change-password.php">


                              <i class="hvr-buzz-out fa fa-key"></i> Change Password</a>
                           </li>
                           <li><a href="logout.php"><i class="hvr-buzz-out fa fa-sign-out"></i> Logout</a></li>
                           
                        </ul>
                     </li><? } ?>

                     <!-- user -->
                    <!--  <li class="dropdown dropdown-user">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="assets/dist/img/avatar5.png" class="img-circle" width="45" height="45" alt="user"></a>
                        <ul class="dropdown-menu" >
                           <li>
                              <a href="profile.html">
                              <i class="fa fa-user"></i> User Profile</a>
                           </li>
                           <li><a href="#"><i class="fa fa-inbox"></i> Inbox</a></li>
                           <li><a href="logout.php">
                              <i class="fa fa-sign-out"></i> Signout</a>
                           </li>
                        </ul>
                     </li> -->
                  </ul>
               </div>
            </nav>
         </header>