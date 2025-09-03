<?
ob_start();
ob_clean();
session_start();
if($_SESSION['USER_ID']=='') header('Location:index.php');
include 'dilg/cnt/join.php';
date_default_timezone_set("Asia/Kolkata");
extract($_REQUEST);

 $ID = $_GET['id'];
$sel_rows=mysqli_query($conn,"select * from orders where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$select_ordes=mysqli_query($conn,"select * from  orders where id='$ID' ");

   $row_ord=mysqli_fetch_array($select_ordes);

   $order_in_for =stripslashes($row_ord['order_in_for']);
   $payment_terms =stripslashes($row_ord['payment_terms']);
   $delivery =stripslashes($row_ord['delivery']);
   $freight_charges =stripslashes($row_ord['freight_charges']);
   $quotation_validation =stripslashes($row_ord['quotation_validation']);
if($payment_terms==''){
    $dn1="display:none;";
   }
   if($delivery==''){
    $dn2="display:none;";
   }
   if($freight_charges==''){
    $dn3="display:none;";
   }
   if($quotation_validation==''){
    $dn4="display:none;";
   }
$terms_conditions =stripslashes($row_ord['terms_condition']);
                                  $auto_id =stripslashes($row_ord['purchase_order_id']);
                                   $Gst_Total =$row_ord['gst_amount'];
                                   $Total_Price =$row_ord['total_price'];
                                   $created_by =stripslashes($row_ord['created_by']);
                                   $select_quo_created=mysqli_query($conn,"select * from  user where Id='$created_by' ");
                                  $row_quo_created=mysqli_fetch_array($select_quo_created);

                                  $Created_by =stripslashes($row_quo_created['emp_name']);
                                  

$select_customer=mysqli_query($conn,"select * from  customer where id='$cus_id' ");
                                  $row_customer=mysqli_fetch_array($select_customer);

                                  $customer_name =stripslashes($row_customer['customer_name']);
                                  $contact_person =stripslashes($row_customer['contact_person']);
$address=stripslashes($row_customer['address']);
$city=stripslashes($row_customer['city']);
$state=stripslashes($row_customer['state']);
if($state !=''){ $state = ', '.$state;
    
}
if($city !=''){ $city = ',<br>'.$city;
    
}

  $select_bank=mysqli_query($conn,"select * from  bank where id='$bank_id' ");
                                  $row_bank=mysqli_fetch_array($select_bank);

                                  $bank_name =stripslashes($row_bank['bank_name']);
                                  $acc_no =stripslashes($row_bank['acc_no']);
                                  $branch =stripslashes($row_bank['branch']);
                                  $ifsc_code =stripslashes($row_bank['ifsc_code']);


 function fetch_data()  
 { 

      include 'dilg/cnt/join.php';
      $ID = $_GET['id'];
      $sel = "select * from ordered_products where order_id = '$ID'";
$sel_rows=mysqli_query($conn,"select * from orders where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
  
    $result = mysqli_query($conn, $sel);  
    $output = '';
    $sno = 0;
      while($row_product=mysqli_fetch_array($result))
       {

        $sno = $sno+1;
        $item_name=$row_product['item_name'];
        $brand_name=$row_product['brand_name'];
        $model_name=$row_product['model_name'];
        $quantity=$row_product['quantity'];
        $product_amount=$row_product['product_amount'];
        $total_price=$row_product['total_price'];
        $gst_amount=$row_product['gst_amount'];
         $gst=$row_product['gst'];
         $order_id=$rows_values['purchase_order_id'];
        $item_total_amount=$row_product['item_total_amount'];
       $withoutGSTTotal =  $item_total_amount / $quantity;
        $desc_notes=$row_product['desc_notes'];
        $desc_notes = str_replace("_",",",$desc_notes);

     if($gst_status == 0){   $output .= '<tr >  
                          <td class="tb-row" style="width:6%; font-weight: normal;font-size:12px;border: 1px solid black;padding:4px;">'.$sno.'</td>  
                           <td class="tb-row" style="text-align:left;width:27%;font-weight: normal;font-size:12px;border: 1px solid black;padding:4px;">'.$brand_name.'   '.$item_name.'   '.$model_name.'<br> '.$desc_notes.'</td>  
                           <td class="tb-row" style="width:6%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">'.$quantity.'</td>
                         <td class="tb-row" style="width:13%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">Rs.'.$product_amount.'</td> 
                          
                            
                              
                          <td class="tb-row" style="width:12%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">Rs.'.$total_price.'</td>
                           <td class="tb-row" style="width:8%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">'.$gst.'%</td>   
                          <td class="tb-row" style="width:13%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">Rs.'.$gst_amount.'</td>  
                          <td class="tb-row" style="text-align:right;width:15%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;"> Rs.'.$item_total_amount.'</td>  
                        
                         
                     </tr>  
                          ';   }
                          else{
                            $output .= '<tr>  
                          <td class="tb-row" style="width:10%;text-align:center; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">'.$sno.'</td>  
                           <td style="text-align:left;width:40%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">'.$brand_name.'    '.$item_name.'    '.$model_name.' <br>'.$desc_notes.'</td>  
                            <td class="tb-row" style="width:15%; font-weight: normal;font-size:12px;text-align:center;border: 1px solid black;padding:15px;">'.$quantity.'</td>
                          <td class="tb-row" style="width:15%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">Rs.'.$withoutGSTTotal.'</td>  
                          
                          <td style="text-align:right;width:20%; font-weight: normal;font-size:12px;border: 1px solid black;padding:15px;">Rs. '.$item_total_amount.'</td>  
                        
                         
                     </tr>  
                          ';
                          }
            
      }  

     
      return $output;  

   }

      require_once('tcpdf/tcpdf.php'); 

      class MYPDF extends TCPDF { 
public function Header() {
      //   $image_file = 'assets/dist/img/Our/logo.png';

      //  $this->SetFont('helvetica', 'I', 8);
       
       
      //  $this->Write(0, '', '', 0,0, 'R', true, 0, false, false, 0);
      //   $this->Ln();
      //   $this->Ln();$this->Ln();$this->Ln();
      // $this->WriteHtmlCell(0,'W: www.futureera.in E: info@futureera.in M: +91 99409 75500', 0,'R', 0);
      //   $this->SetTextColor(167, 147, 68);

      //   $this->Image($image_file, 15, 12, 40, 21);
    }


    public function Footer() {
        // Position at 25 mm from bottom
        $this->SetY(-15);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        
        $this->Cell(0, 0, 'M/s. Future Era Digital Solutions,#23, 1st Floor, Bharathi Colony 1st Street (West),Peelamedu, Coimbatore – 641 004,', 0, 0, 'C');
        $this->Ln();
        $this->Cell(0,0,'W: www.futureera.in E: info@futureera.in M: +91 99409 75500', 0, false, 'C', 0, '', 0, false, 'T', 'M');
        
        // Page number
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
    
}
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
// set document information
$pdf->SetCreator(PDF_CREATOR);
//$pdf->SetAuthor('Nilesh Zemse');
$pdf->SetTitle('Future Era');
//$pdf->SetSubject('Invoice');
//$pdf->SetKeywords('PDF, Invoice');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->SetFont('helvetica', '', 15); 

$pdf->AddPage();





      // $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
      // $obj_pdf->SetCreator(PDF_CREATOR);  
      // $obj_pdf->SetTitle("Future Era");  
      // $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
      // $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
      // $obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
      // $obj_pdf->SetDefaultMonospacedFont('helvetica');  
      // $obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
      // $obj_pdf->SetMargins(PDF_MARGIN_LEFT, '10', PDF_MARGIN_RIGHT);  
      // $obj_pdf->setPrintHeader(false);  
      // $obj_pdf->setPrintFooter(false);
      // $obj_pdf->writeHTML($footertext, false, true, false, true);  
      // $obj_pdf->SetAutoPageBreak(TRUE, 10);  
      // $obj_pdf->SetFont('helvetica', '', 10);  
      // $obj_pdf->AddPage();
    


//       $obj_pdf->setPrintHeader(true);
// $obj_pdf->setPrintFooter(true);

// $obj_pdf->setFooterFont(array("", "", 9));
// $obj_pdf->SetFooterData('dfdf', 'dfdf', 'Document Title', 'Document Footer Text');
// $obj_pdf->AddPage();
// $obj_pdf->SetFont("", "", 10);
// $obj_pdf->Cell(0,10,"Internal text",1,1,'C'); 
    
 


      
                $htmlData   .=  '<style>
.tr-head {
  background-color:#163875;
  color:#fff;

}
.head{
  background-color:#8cc04c;
  color:#fff;
}
.tb-row{
padding:30px;
  margin-bottom:20px;
}
.mt-10{
  margin-top:0px;
}
.mb-10{
text-align:center;
line-height:0;
}
</style>';
  $htmlData   .=  '<table><tr><td style="text-align:left;"><img src="assets/dist/img/Our/logo.png" width="150px;"></td><td style="text-align:right;font-family:helvetica ; font-size:16px; font-weight: bold;"><h5>Date:'.date('d-m-Y ', strtotime($created_datetime)).'</h5><br><h5>Quotation Number:'.$auto_id.'</h5><br><h5>GST No : 33AAFFF2052A1Z9</h5></td></tr></table>';
  
  $htmlData   .=  '<div><p style="text-align:left;font-size:13px;font-weight:bold;">To</p><p style="font-weight: normal; font-size:14px;">'.$customer_name.',<br>'.$address.''.$city.$state.'</p><h6>Kind Attention '.$contact_person.',</h6><h6 style="font-weight: normal";>Greeting of the Day!!</h6><h6 style="text-align:left;">Dear Sir/Madam,<br><br>Sub: '.$description.'<br></h6><h5 class="mb-10" >Quotation Details</h5></div>';
if($gst_status ==0){  
$htmlData   .=  '<table class="mt-10" style="border-collapse: collapse;
  width: 100%;border: 0px solid #ddd;">
 <tr class="tr-head" class="head"> 

 <th style="border: 0px solid #ddd;" width="100%"> </th>
 </tr>
            <tr class="tr-head">
                <th style="width:6%; font-weight: normal;font-size:14px;border: 0px solid #ddd;">SNo</th>  
                <th style="width:27%; text-align:center;font-weight: normal;font-size:14px;border: 0px solid #ddd;">Description</th>  
                
                
                <th style="width:6%; font-weight: normal;font-size:14px;border: 0px solid #ddd;">Qty </th>  
                <th style="width:13%; font-weight: normal;font-size:14px;border: 0px solid #ddd;">Unit Price</th>  
                <th style="width:12%; font-weight: normal;font-size:14px;border: 0px solid #ddd;">Amount</th>  
              <th style="width:8%; font-weight: normal;font-size:14px;border: 0px solid #ddd;">GST %</th>
                <th style="width:13%; font-weight: normal;font-size:14px;border: 0px solid #ddd;">GST Amount</th>
                <th style="width:15%;text-align:center; font-weight: normal;font-size:14px;border: 0px solid #ddd;">Total </th> 
                  
                
                 
              
                
           </tr> 
  
'; }
else{
  $htmlData   .=  '<table style="border-collapse: collapse;
  width: 100%;border: 0px solid #ddd;">
 <tr class="tr-head" class="head"> 
 <th style="border: 0px solid #ddd;" width="100%"> </th>
 </tr>
            <tr class="tr-head">
                <th style="width:10%; text-align:center;font-weight: normal;font-size:14px;border: 0px solid #ddd;">SNo</th>  
                <th style="width:40%;text-align:center; font-weight: normal;font-size:14px;border: 0px solid #ddd;">Description</th>  
                 <th style="width:15%; font-weight: normal;text-align:center;font-size:14px;border: 0px solid #ddd;">Qty </th>
                <th style="width:15%; font-weight: normal;text-align:center;font-size:14px;border: 0px solid #ddd;">Unit Price</th>  
                
                <th style="width:20%; font-weight: normal;text-align:center;font-size:14px;border: 0px solid #ddd;">Total </th> 
                  
                
                 
              
                
           </tr> 
  
'; 
}
$htmlData .= fetch_data(); 

if($total_status ==0){  
if($gst_status ==0){   
$htmlData .= '<tr>
                <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td>  
              <td style="font-weight: normal;font-size:12px;border: 1px solid black;">Total</td>  
                <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td> 
                <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td>
                <td style="font-weight: normal;font-size:12px;border: 1px solid black;">Rs.'.$Total_Price.'</td> 
                <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td>
               <td style="text-align:center;font-weight: normal;font-size:12px;border: 1px solid black;">Rs.'.$Gst_Total.'</td>  
               
               <td style="text-align:right;font-weight: normal;font-size:12px;border: 1px solid black;">Rs.'.$total_order_amount.'</td>  
                
           </tr> '; 
           } else {
$htmlData .= '<tr>
                <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td>  
              <td style="font-weight: normal;font-size:12px;border:1px solid black;"></td>  
                <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td> 
                
               <td style="text-align:center;font-weight: normal;font-size:12px;border: 1px solid black;">Total</td>  
               
               <td style="text-align:right;font-weight: normal;font-size:12px;border: 1px solid black;">Rs.'.$total_order_amount.'</td>  
                
           </tr>
           <tr>
           <td  style="font-weight: normal;font-size:12px;border: 1px solid black;"></td>
           <td  style="font-weight: normal;font-size:12px;border: 1px solid black;"></td>
           <td  style="font-weight: normal;font-size:12px;border: 1px solid black;">Inclusive of all GST</td>
           <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td>
           <td style="font-weight: normal;font-size:12px;border: 1px solid black;"></td></tr> '; 
         }

}
      $htmlData .= '</table>';
        $htmlData   .=  '<br><br><table><tr><td style="text-align:left;width:60%; font-size:16px;"><h5 style="text-align:left;line-height:0.5;"><br style="line-height:0.4;">Terms & Conditions :</h5><h5 style="font-weight: normal; line-height:1;"><ul><li style="'.$dn1.'">'.$payment_terms.'</li><li style="'.$dn2.'">'.$delivery.'</li><li style="'.$dn3.'">'.$freight_charges.'</li><li style="'.$dn4.'">'.$quotation_validation.'</li></ul></h5></td><td style="text-align:left;font-family: helvetica; font-size:16px; font-weight: bold;"><h5 style="text-align:left;">Order In Favour '.$order_in_for.'</h5> <br><h5 style="font-weight: normal;">Account Name : Future Era Digital Solutions</h6><br><h5 style="font-weight: normal;">Bank Name : '.$bank_name.'</h6><br><h5 style="font-weight: normal;">A/c No : '.$acc_no.'</h6><br><h5 style="font-weight: normal;">Branch :'.$branch.'</h6><br><h5 style="font-weight: normal;">IFSC Code : '.$ifsc_code.'</h6></td></tr></table>';
     
        $htmlData   .=  '<div class="div-width"><h6 style="text-align:right;font-weight: normal;">sd/-</h6><h6 style="text-align:right;font-weight: normal;">Prepared By :<b> '.$prepared_by.'</b></h6> </div>';
         
    
    
     // $obj_pdf->writeHTML($footertext, false, true, false, true);  
  
                $htmlData   .=  '</body></html>';

        //$obj_pdf->writeHTML($htmlData, true, false, false, false, ''); 
      //$obj_pdf->Output('file.pdf', 'I');  
 $pdf->writeHTML($htmlData, true, false, true, false, '');

// - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

// reset pointer to the last page
$pdf->lastPage();


// ---------------------------------------------------------

//Close and output PDF document
$pdf_file_name = "<?=$customer_name;?>.pdf";
$pdf->Output($pdf_file_name, 'I');
