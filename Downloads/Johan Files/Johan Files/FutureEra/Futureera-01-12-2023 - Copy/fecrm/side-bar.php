<? $Pagename=basename($_SERVER['PHP_SELF']); ?>
  <div class="sidebar">
               <!-- sidebar menu -->
               <ul class="sidebar-menu">
                  <? if($_SESSION['user_type'] =='0' || $_SESSION['user_type'] =='6' ) { ?> 
                 <li class="<? if($Pagename=='home.php') { ?>active<? } ?>">
                     <a href="home.php"><i class="fa fa-tachometer"></i><span>Dashboard</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li> 
                  
         <? /*    <!--   <li class="treeview  <? if($Pagename=='manage-menu.php' || $Pagename=='manage-category.php' || $Pagename=='manage-sub-category.php' || $Pagename=='manage-brand.php' || $Pagename=='manage-pincode.php') { ?>active<? } ?> ">
                     <a href="#">
                     <i class="hvr-buzz-out fa fa-list"></i><span>Pincode Master</span>
                     <span class="pull-right-container">
                     <i class="fa fa-angle-left pull-right"></i>
                     </span>
                     </a>
                     <ul class="treeview-menu" style="border-bottom: 1px solid rgb(119 79 0)">
                      <? /*  <li ><a href="manage-menu.php" <? if($Pagename=='manage-menu.php') { ?>class="active-color" <? } ?>>Manage Menu</a></li>
                        <li ><a href="manage-category.php" <? if($Pagename=='manage-category.php') { ?>class="active-color" <? } ?>>Manage Category</a></li>
                        <li ><a href="manage-sub-category.php" <? if($Pagename=='manage-sub-category.php') { ?>class="active-color" <? } ?>>Manage Sub Category</a></li> 
                      <li ><a href="manage-brand.php" <? if($Pagename=='manage-brand.php') { ?>class="active-color" <? } ?>>Manage Brand</a></li> 
                      <li ><a href="manage-pincode.php" <? if($Pagename=='manage-pincode.php') { ?>class="active-color" <? } ?>>Manage Pin Code</a></li>
                     </ul>
                  </li> -->  */ ?>

                  
 <li class="<? if($Pagename=='list-quotation.php') { echo "active"; } ?>">
                     <a href="list-quotation.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Quotation</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>

                    <!--  -->
<li class="<? if($Pagename=='list-sales.php') { echo "active"; } ?>">
                     <a href="list-sales.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Service</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>

                  
<li class="<? if($Pagename=='list-timesheet.php') { echo "active"; } ?>">
                     <a href="list-timesheet.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Time Sheet</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>


<li class="treeview <? if($Pagename=='service-report.php' || $Pagename=='quotation-report.php' || $Pagename=='product-report.php' || $Pagename=='customer-report.php') { ?> active<? } ?>">
                     <a href="#">
                     <i class="hvr-buzz-out fa fa-product-hunt" ></i><span>Reports</span>
                     <span class="pull-right-container">
                     <i class="fa fa-angle-left pull-right"></i>
                     </span>
                     </a>
                     <ul class="treeview-menu" style="border-bottom: 1px solid rgb(140,192,76)">
                          <li ><a href="quotation-report.php" <? if($Pagename=='quotation-report.php' || $Pagename=='view-quotation-report.php') { ?>class="active-color" <? } ?>> Quotation Report</a></li>
                        <li ><a href="service-report.php" <? if($Pagename=='service-report.php') { ?>class="active-color" <? } ?>> Service Report</a></li>
                      
                        <li ><a href="product-report.php" <? if($Pagename=='product-report.php' || $Pagename=='product-report.php') { ?>class="active-color" <? } ?>> Product Report</a></li>
                        <li ><a href="customer-report.php" <? if($Pagename=='customer-report.php' || $Pagename=='product-report.php') { ?>class="active-color" <? } ?>> Customer Report</a></li>

                     </ul>
                  </li>






               <? } ?>







<? if($_SESSION['user_type'] =='0' ) { ?>

                 <li class="treeview  <? if($Pagename=='add-bank.php' || $Pagename=='add-customer.php' || $Pagename=='add-service.php') { ?>active<? } ?> ">
                     <a href="#">
                     <i class="hvr-buzz-out fa fa-list"></i><span>Manage Master</span>
                     <span class="pull-right-container">
                     <i class="fa fa-angle-left pull-right"></i>
                     </span>
                     </a>
                     <ul class="treeview-menu" style="border-bottom: 1px solid rgb(140,192,76)">
                        <li ><a href="add-bank.php" <? if($Pagename=='add-bank.php') { ?>class="active-color" <? } ?>>Bank Master</a></li>
                        <li ><a href="add-customer.php" <? if($Pagename=='add-customer.php') { ?>class="active-color" <? } ?>>Customer Master</a></li>
                        <li ><a href="add-service.php" <? if($Pagename=='add-service.php') { ?>class="active-color" <? } ?>>Service Company Master</a></li> 
                     
                     </ul>
                  </li>

                     <li class="treeview  <? if($Pagename=='manage-menu.php' || $Pagename=='manage-category.php' || $Pagename=='manage-sub-category.php' || $Pagename=='manage-brand.php' || $Pagename=='manage-pincode.php') { ?>active<? } ?> ">
                     <a href="#">
                     <i class="hvr-buzz-out fa fa-list"></i><span>Brand Master</span>
                     <span class="pull-right-container">
                     <i class="fa fa-angle-left pull-right"></i>
                     </span>
                     </a>
                     <ul class="treeview-menu" style="border-bottom: 1px solid rgb(140,192,76)">
                        <li ><a href="manage-menu.php" <? if($Pagename=='manage-menu.php') { ?>class="active-color" <? } ?>>Manage Item</a></li>
                        <li ><a href="manage-category.php" <? if($Pagename=='manage-category.php') { ?>class="active-color" <? } ?>>Manage Brand</a></li>
                        <li ><a href="manage-sub-category.php" <? if($Pagename=='manage-sub-category.php') { ?>class="active-color" <? } ?>>Manage Model</a></li> 
                     
                     </ul>
                  </li>

                   <li class="treeview <? if($Pagename=='add-employee.php' || $Pagename=='list-employee.php' || $Pagename=='view-employee.php') { ?> active<? } ?>">
                     <a href="#">
                     <i class="hvr-buzz-out fa fa-product-hunt" ></i><span>Manage Employee</span>
                     <span class="pull-right-container">
                     <i class="fa fa-angle-left pull-right"></i>
                     </span>
                     </a>
                     <ul class="treeview-menu" style="border-bottom: 1px solid rgb(140,192,76)">
                        <li ><a href="add-employee.php" <? if($Pagename=='add-employee.php') { ?>class="active-color" <? } ?>>Add Employee</a></li>
                        <li ><a href="list-employee.php" <? if($Pagename=='list-employee.php' || $Pagename=='view-employee.php') { ?>class="active-color" <? } ?>>List Employee</a></li>

                     </ul>
                  </li>
<? } ?>
<? /*<li class="<? if($Pagename=='service-report.php') { ?>active<? } ?>">
                     <a href="service-report.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Report</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li> */ ?>


                  <? if($_SESSION['user_type'] =='4' ) { ?>


<li class="<? if($Pagename=='home.php') { ?>active<? } ?>">
                     <a href="home.php"><i class="fa fa-tachometer"></i><span>Dashboard</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>


                   <li class="treeview <? if($Pagename=='add-employee.php' || $Pagename=='list-employee.php' || $Pagename=='view-employee.php') { ?> active<? } ?>">
                     <a href="#">
                     <i class="hvr-buzz-out fa fa-product-hunt" ></i><span>Manage Employee</span>
                     <span class="pull-right-container">
                     <i class="fa fa-angle-left pull-right"></i>
                     </span>
                     </a>
                     <ul class="treeview-menu" style="border-bottom: 1px solid rgb(140,192,76)">
                        <li ><a href="add-employee.php" <? if($Pagename=='add-employee.php') { ?>class="active-color" <? } ?>>Add Employee</a></li>
                        <li ><a href="list-employee.php" <? if($Pagename=='list-employee.php' || $Pagename=='view-employee.php') { ?>class="active-color" <? } ?>>List Employee</a></li>

                     </ul>
                  </li>

                     <li class="<? if($Pagename=='list-quotation.php') { echo "active"; } ?>">
                     <a href="list-quotation.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Quotation</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>



<li class="<? if($Pagename=='list-timesheet.php') { echo "active"; } ?>">
                     <a href="list-timesheet.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Time Sheet</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>
                     <? } ?>


                     <? if($_SESSION['user_type'] =='5' ) { ?>


<li class="<? if($Pagename=='home.php') { ?>active<? } ?>">
                     <a href="home.php"><i class="fa fa-tachometer"></i><span>Dashboard</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>


                   <li class="treeview <? if($Pagename=='add-employee.php' || $Pagename=='list-employee.php' || $Pagename=='view-employee.php') { ?> active<? } ?>">
                     <a href="#">
                     <i class="hvr-buzz-out fa fa-product-hunt" ></i><span>Manage Employee</span>
                     <span class="pull-right-container">
                     <i class="fa fa-angle-left pull-right"></i>
                     </span>
                     </a>
                     <ul class="treeview-menu" style="border-bottom: 1px solid rgb(140,192,76)">
                        <li ><a href="add-employee.php" <? if($Pagename=='add-employee.php') { ?>class="active-color" <? } ?>>Add Employee</a></li>
                        <li ><a href="list-employee.php" <? if($Pagename=='list-employee.php' || $Pagename=='view-employee.php') { ?>class="active-color" <? } ?>>List Employee</a></li>

                     </ul>
                  </li>
<li class="<? if($Pagename=='list-sales.php') { echo "active"; } ?>">
                     <a href="list-sales.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Service</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>
                    


<li class="<? if($Pagename=='list-timesheet.php') { echo "active"; } ?>">
                     <a href="list-timesheet.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Time Sheet</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>
                     <? } ?>


                      <? if($_SESSION['user_type'] =='1' ) { ?>

                        <li class="<? if($Pagename=='list-quotation.php') { echo "active"; } ?>">
                     <a href="list-quotation.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Quotation</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>

                        <? } ?>


                           <? if($_SESSION['user_type'] =='2' ) { ?>

                       <li class="<? if($Pagename=='list-sales.php') { echo "active"; } ?>">
                     <a href="list-sales.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Service</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>
                        <? } ?>

                         <? if($_SESSION['user_type'] =='3' ) { ?>


  <li class="<? if($Pagename=='list-quotation.php') { echo "active"; } ?>">
                     <a href="list-quotation.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Quotation</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>




<li class="<? if($Pagename=='list-sales.php') { echo "active"; } ?>">
                     <a href="list-sales.php">
                     <i class="hvr-buzz-out fa fa-truck"></i> <span>Manage Service</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>



                            <? } ?>

 <? if($_SESSION['user_type'] !='' ) { ?> 
                 <li>
                     <a href="change-password.php">
                     <i class="hvr-buzz-out fa fa-key"></i> <span>Change Password</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li>
                  <li>
                     <a href="logout.php">
                     <i class="hvr-buzz-out fa fa-sign-out"></i> <span>Logout</span>
                     <span class="pull-right-container">
                     </span>
                     </a>
                  </li> <? } ?>
               </ul>
            </div>