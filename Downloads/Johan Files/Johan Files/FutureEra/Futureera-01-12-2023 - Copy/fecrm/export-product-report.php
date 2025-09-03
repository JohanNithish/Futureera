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
	
		$result = mysqli_query($conn, $sel);  
		$output = '';

   		while($row_product=mysqli_fetch_array($result))
       {

      $product_id=$row_product['id'];
                                  $OrderId=$row_product['order_id'];
                                  $created_datetime=$row_product['created_datetime'];
                                  $item_name=$row_product['item_name'];
                                  $brand_name=$row_product['brand_name'];
                                  $model_name=$row_product['model_name'];
                                  $quantity=$row_product['quantity'];
                                  $total_price=$row_product['total_price'];
                                   $product_amount=$row_product['product_amount'];


                                  $select_PRO=mysqli_query($conn,"select * from  orders where id ='$OrderId' ");
                                  $row_name=mysqli_fetch_array($select_PRO);

                                  $PRO_NAME =stripslashes($row_name['purchase_order_id']);

        
                            

        $output .= '<tr>  
                          <td>'.date('d-m-Y ', strtotime($created_datetime)).'</td>
                            
                      <td> '.$PRO_NAME.'</td> 

                        <td> '.$item_name.'</td> 
                          <td> '.$brand_name.'</td>    
                         <td> '.$model_name.'</td>  
                            <td> '.$product_amount.'</td>
                           <td> '.$quantity.'</td>  
                            <td> '.$total_price.'</td>  
                         
                        
                          
                      
                          
                         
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
                $htmlData   .=  '<div><h2 >Report Type :  Product</h2><h4>Count - '.$row_count.' || FromDate - '.$fromDate.' || To Date-'.$endDate.'</h4></div><table>
  <tr class="tr-head">  
                <th width="13%">Date</th>  
                <th width="7%">Order ID</th>  
                <th width="10%">Gadgets Name</th> 
                  <th width="15%">Brand Name</th> 
                    <th width="20%">Model Name</th>
                    <th width="10%">Product Amount</th>
                <th width="10%">Quantity</th>  
                <th width="18%">Total Price</th>  
              
                  
                 
                 
              
                
           </tr>  
  
';
$htmlData .= fetch_data();  
      $htmlData .= '</table>';
                $htmlData   .=  '</body></html>';
        $obj_pdf->writeHTML($htmlData, true, false, false, false, ''); 
      $obj_pdf->Output('file.pdf', 'I');  
 } 

?>