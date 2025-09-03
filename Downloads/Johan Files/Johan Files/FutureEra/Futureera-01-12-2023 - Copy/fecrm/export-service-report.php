<?
ob_start();
ob_clean();
session_start();
if($_SESSION['USER_ID']=='') header('Location:index.php');
include 'dilg/cnt/join.php';
date_default_timezone_set("Asia/Kolkata");
extract($_REQUEST);
$sel1 = $_POST['q'];

    $result1 = mysqli_query($conn, $sel1);
   $row_count=mysqli_num_rows($result1);
 function fetch_data()  
 { 

  		include 'dilg/cnt/join.php';
  		$sel = $_POST['q'];
	$fromDate = $_POST['fromDate'];
      $endDate = $_POST['endDate'];
        $Service_Name = $_POST['Service_Name'];
      
		$result = mysqli_query($conn, $sel);  
		$output = '';

   		while($row_product=mysqli_fetch_array($result))
       {

        $row_id=$row_product['id'];
				$status=$row_product['status'];
				$cus_id=$row_product['cus_id'];
				$service_detail=$row_product['service_detail'];
				$service_type=$row_product['service_type'];
				$emp_name=$row_product['emp_name'];
				$total_products=$row_product['total_products'];
				$company_name=$row_product['company_name'];
				$remarks=$row_product['remarks'];
				$charges=$row_product['charges'];
				$service_status=$row_product['service_status'];
        $notes=$row_product['notes'];
        $created_datetime=$row_product['created_datetime'];

        if($service_status == 0){
        $service_status=
        '<span class="label label-pending ">Pending</span>';
        }
        elseif($service_status == 1){
        $service_status='<span class="label label-process ">On Process</span>';
        }
        elseif($service_status == 2){
        $service_status=
        '<span class="label label-paid ">Completed</span>';
        }
        elseif($service_status == 3){
        $service_status='<span class="label label-cancel ">Cancelled</span>'; 
        }

                             
 $select_customer=mysqli_query($conn,"select * from  customer where id='$cus_id' ");
                                  $row_customer=mysqli_fetch_array($select_customer);

                                  $customer_name =stripslashes($row_customer['customer_name']);
                                  $mobile_number =stripslashes($row_customer['mobile_number']);
                                  $email =stripslashes($row_customer['email']);
                                  $city =stripslashes($row_customer['city']);

        
                            

        $output .= '<tr>  
                          <td>'.date('d-m-Y ', strtotime($created_datetime)).'</td>  
                          <td>FE'.$row_id.'</td>  
                          <td>'.$customer_name.'<br>'.$mobile_number.'</td>  
                          <td>Rs.'.$charges.'</td>  
                          <td>'.$service_detail.'</td>  
                          <td>'.$total_products.'</td>  
                          <td> '.$notes.'</td>  
                        
                          
                          <td>'.$service_status.'</td>  
                          
                         
                     </tr>  
                          ';  
            
      }  
     
      return $output;  

   }

if(isset($_POST["generate_pdf"]))  
 {  

      require_once('tcpdf/tcpdf.php');  
      $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
      $obj_pdf->SetCreator(PDF_CREATOR);  
      $obj_pdf->SetTitle("Future Era");  
      $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
      $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
      $obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
      $obj_pdf->SetDefaultMonospacedFont('helvetica');  
      $obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
      $obj_pdf->SetMargins(PDF_MARGIN_LEFT, '10', PDF_MARGIN_RIGHT);  
      $obj_pdf->setPrintHeader(false);  
      $obj_pdf->setPrintFooter(false);  
      $obj_pdf->SetAutoPageBreak(TRUE, 10);  
      $obj_pdf->SetFont('helvetica', '', 10);  
      $obj_pdf->AddPage();  
    
      $htmlData   =   '<html><head>';
                $htmlData   .=  '<style>
table, td, th {  
  border: 1px solid #ddd;
  text-align: left;
}

table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  padding: 15px;
   border: 1px solid #ddd;
   text-align:center;
}
.tr-head {
	background-color:#780006;
	color:#fff;

}
.div-width{
	width:100%;
	
	padding:10px;
	margin-bottom:20px;
	
}
.paid-label{
  background-color:green;
  color:#fff
}
.img-cen{
	
	text-align:center;
}
.div-width p{
	text-align:center;
}


</style>';
             
                $htmlData   .=  '</head><body>';
                $htmlData   .=  '<div class="div-width"><h1 style="text-align:center">FUTURE ERA</h1><p style="text-transform:uppercase;">110, Raju Naidu Street, Tatabad,<br>Coimbatore - 12, Tamilnadu. - <b>70103 66177</b></p></div>';
                $htmlData   .=  '<div><h2 >Report Type :  Service - '.$Service_Name.'</h2><h4>Count-'.$row_count.' || From Date - '.$fromDate.' ||  To Date - '.$endDate.'  </h4></div><table>
  <tr class="tr-head">  
                <th width="13%">Date</th>  
                <th width="7%">ID</th>  
                <th width="20%">Cust Details</th>  
                <th width="10%">Charges</th>  
                <th width="15%">Details</th>  
                <th width="13%">Total Items</th>  
                <th width="16%">Notes</th> 
                  
                <th width="11%">Status</th>  
                 
              
                
           </tr>  
  
';
$htmlData .= fetch_data();  
      $htmlData .= '</table>';
                $htmlData   .=  '</body></html>';
        $obj_pdf->writeHTML($htmlData, true, false, false, false, ''); 
      $obj_pdf->Output('file.pdf', 'I');  
 } 

?>