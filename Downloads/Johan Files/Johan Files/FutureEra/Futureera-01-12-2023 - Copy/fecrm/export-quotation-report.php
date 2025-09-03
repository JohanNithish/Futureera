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
      $Quote_Name = $_POST['Quote_Name'];
  
    $result = mysqli_query($conn, $sel);  
    $output = '';

      while($row_product=mysqli_fetch_array($result))
       {

      $sno = $sno+1; 
                                  $row_id=$row_product['id'];
                                  $order_id=$row_product['purchase_order_id'];
                                  $cus_id=$row_product['cus_id'];
                                  $bank_id=$row_product['bank_id'];
                                  $contact_name=$row_product['contact_name'];
                                  $total_order_amount=$row_product['total_order_amount'];
                                  $total_products=$row_product['total_products'];
                                  $created_datetime= $row_product['created_datetime'];

                                  $select_customer=mysqli_query($conn,"select * from  customer where id='$cus_id' ");
                                  $row_customer=mysqli_fetch_array($select_customer);

                                  $customer_name =stripslashes($row_customer['customer_name']);
                                  $mobile_number =stripslashes($row_customer['mobile_number']);
                                  $email =stripslashes($row_customer['email']);
                                  $city =stripslashes($row_customer['city']);

$notes =stripslashes($row_product['notes']);
$quotation_status =stripslashes($row_product['quotation_status']);

                                  $select_bank=mysqli_query($conn,"select * from  bank where id='$bank_id' ");
                                  $row_bank=mysqli_fetch_array($select_bank);

                                  $bank_name =stripslashes($row_bank['bank_name']);
                                  $acc_no =stripslashes($row_bank['acc_no']);
                                  $branch =stripslashes($row_bank['branch']);
                                  $ifsc_code =stripslashes($row_bank['ifsc_code']);

                                 if($quotation_status == 0){
                                    $quotation_status=
                                    '<span class="label label-pending ">Pending</span>';
                                 }
                                 elseif($quotation_status == 1){
                                     $quotation_status='<span class="label label-process ">On Process</span>';
                                 }

                                 elseif($quotation_status == 2){
                                     $quotation_status=
                                    '<span class="label label-pending ">Closed & Unpaid</span>';
                                 }
                                 elseif($quotation_status == 3){
                                     $quotation_status='<span class="label label-paid ">Closed & Paid</span>'; 
                                 }
                                 elseif($quotation_status == 4){
                                     $quotation_status='<span class="label label-cancel ">Cancelled</span>'; 
                                 }

                                  if($delivery_status == 1){
                                    $delivery_status='<span class="label-custom label label-default">Delivered</span>';
                                 }else{
                                     $delivery_status='<span class="label-danger label label-default">Not Delivered</span>'; 
                                 }

                                  if($payment_status == 1){
                                    $payment_status='<span class="label label-success ">Paid</span>';
                                 }else{
                                     $payment_status='<span class="label label-warning ">Un Paid</span>'; 
                                 }
                                
        
                            

        $output .= '<tr>  
                          <td>'.date('d-m-y ', strtotime($created_datetime)).'</td>
                            
                        <td> '.$order_id.'</td> 
                          <td> '.$customer_name.'</td>    
                         <td> '.$total_products.'</td>  
                            <td> '.$total_order_amount.'</td>
                           <td> '.$notes.'</td>  
                            <td> '.$mobile_number.'</td>  
                         <td> '.$email.'</td> 
 <td> '.$quotation_status.'</td>
                        
                          
                      
                          
                         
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
                $htmlData   .=  '<div><h2 >Report Type :  Quotation - '.$Quote_Name.'</h2><h4>Total Count - '.$row_count.' || From Date - '.$fromDate.'      ||    To Date - '.$endDate.'  </h4></div><table>
  <tr class="tr-head">  

                <th width="10%">Date</th>  
                <th width="8%">Q.No</th>  
                <th width="13%">Customer<br>Name</th> 
                  <th width="10%">Total<br>Items</th> 
                    <th width="13%">Total<br>Amount</th>
                    <th width="10%">Notes</th>
                <th width="15%">Mobile<br>Number</th>  
                <th width="18%">Email</th> 
                <th width="10%">Status</th> 
              
                  
                 
                 
              
                
           </tr>  
  
';
$htmlData .= fetch_data();  
      $htmlData .= '</table>';
                $htmlData   .=  '</body></html>';
        $obj_pdf->writeHTML($htmlData, true, false, false, false, ''); 
      $obj_pdf->Output('file.pdf', 'I');  
 } 

?>