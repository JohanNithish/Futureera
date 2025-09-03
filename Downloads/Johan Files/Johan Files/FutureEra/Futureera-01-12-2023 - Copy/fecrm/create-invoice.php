<?
$table_border_color = '<style type="text/css">table.products {border:0.5px solid #891a32;}table.products td {border:0.5px solid #891a32;} </style>';

//for displaying payments terms & conditions starts
$Get_invoice_payment_terms=mysqli_query($conn,"select * from common_news where type = 'Notes' and subtype = 'Invoice' and status='A' order by sorting_points asc, id asc limit 5");
if(mysqli_num_rows($Get_invoice_payment_terms)>0)
{
	$sno=1;
	$invoice_payment_terms_rows .= '<tr><td align="left" valign="top"><table style="page-break-inside:avoid" align="left" width="100%" cellpadding="0" cellspacing="0"><tr><td align="left" colspan="2" height="40" valign="middle"><strong>Payment Terms & Conditions:-</strong></td></tr>';
	
	while($invoice_payment_terms_details=mysqli_fetch_array($Get_invoice_payment_terms))
	{
		$sno= $sno + 1;
		$invoice_payment_terms = stripslashes($invoice_payment_terms_details['description']);
		$invoice_payment_terms_rows .= '<tr><td align="right" valign="middle" width="5"><span style="font-size:14px; font-weight:bold; text-align:right !important;">&lowast;</span></td><td align="left" valign="middle" style="margin:15px 0px !important"> &nbsp;'.$invoice_payment_terms.'</td></tr>';
	}
	$invoice_payment_terms_rows .= '</table></td></tr>';
}
else
{
	$invoice_payment_terms_rows ='';
}
//for displaying payments terms & conditions ends

// for creating total product amount tables with total amount starts
if(count($rcategory_id) > 0)
{
	
	$product_table_rows .= '<tr><td align="center" valign="top"><table align="center" width="100%" cellpadding="0" cellspacing="0" class="products"><tr style="background:#891a32;"><td align="center" height="20" valign="middle" style="width:5% !important; color:#ffffff;" ><strong>S.No</strong></td><td align="center" valign="middle" style="width:43% !important; color:#ffffff;"><strong>Particulars</strong></td><td align="center" valign="middle" style="width:6% !important; color:#ffffff;" ><strong>Qty</strong></td><td align="center" valign="middle" style="width:6% !important; color:#ffffff;" ><strong>Rate</strong></td><td align="center" valign="middle" style="width:17% !important; color:#ffffff;" ><strong>Chargeable Amount</strong></td><td align="center" valign="middle" style="width:7% !important; color:#ffffff;" ><strong>GST %</strong></td><td align="center" valign="middle" style="width:11% !important; color:#ffffff;" ><strong>GST Amount</strong></td><td align="center" valign="middle" style="width:11% !important; color:#ffffff;"><strong>Total Amount</strong></td></tr>';

	for($j=0; $j<count($rcategory_id); $j++)
	{
		$SN0 = $j + 1;
		
		if($rcategory_id[$j] > 0)
		{
			//for displaying product name starts
			$Get_Product_Name = mysql_query("select * from category where id=".$rcategory_id[$j]."");
			$Fetch_Product_Name = mysql_fetch_object($Get_Product_Name);
			$Product_Name_Value = $Fetch_Product_Name['category_name'];
			
			//for displaying product name ends
		}
		else
		{
			$Product_Name_Value = '';
			$Product_Code_Value = '';
		}

		$product_table_rows .= '<tr>
        <td align="center" valign="middle" >'.$SN0.'</td>
        <td align="center" valign="middle" >'.$Product_Name_Value.' - '.$Product_Code_Value.'</td>
        <td align="center" valign="middle" >'.$qty[$j].'</td>      
        <td align="center" valign="middle" >'.$price[$j].'</td>
        <td align="center" valign="middle" >'.$price[$j].'</td>
        <td align="center" valign="middle" >'.$gst[$j].'</td>
		<td align="center" valign="middle" >'.$gst[$j].'</td>
          <td align="right" valign="middle" style=" padding-right:5px;" >'.number_format($total[$j],'2').'</td>
        </tr>';
	}
	
	// for total invoice amout table row
	$product_table_rows .= '<tr>
        <td align="right" colspan="7" valign="middle" style=" padding-right:10px;" ><strong>Total Amount</strong></td>
        <td align="right" valign="middle" style=" padding-right:5px;" > <strong>'.number_format($total,2).'</strong></td>
        </tr>';
	
	$product_table_rows .= '</table></td>
  </tr>';
}
// for creating total product amount tables with total amount ends
$invoice_amount_in_words = getIndianCurrency($total_order_amount);

$html1 = '
<body style="background:url(images/watermark.png); background-position:center; background-repeat:no-repeat"><table align="center" width="90%" cellpadding="0" cellspacing="0" style="color:#000000;">
<tr>
    <td align="center" valign="top"><table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td align="left" width="55%" valign="top" style="padding-left:0px;">
		  <table align="left" width="100%" border="0" cellpadding="0" cellspacing="0">
		  <tr><td align="left" valign="top" colspan="2" style="padding-left:0px;"><strong>To:<br>M/s. '.$total.'</strong><br />'.$total.'</td></tr>
		  <tr><td align="left" width="40%" valign="middle" style="padding-left:0px;"><strong>GST Number</strong></td><td align="left" width="60%" valign="middle">: '.$total.'</td></tr>
		  <tr><td align="left" valign="middle" style="padding-left:0px;"><strong>Purchase Order Number</strong></td><td align="left" valign="middle">: '.$total.'</td></tr>
		  <tr><td align="left" valign="middle" style="padding-left:0px;"><strong>Purchase Order Date</strong></td><td align="left" valign="middle">: '.$total.'</td></tr>
		  </table></td>
		  
          <td align="right" width="45%" valign="top"><table align="right" width="100%" border="0" cellpadding="0" cellspacing="0">
			  <tr>
                <td align="left" valign="middle"></td>
                <td align="left" valign="middle" style="padding-left:6px;"><strong>';
				$original_invoice_type_name = 'Original ';
				$duplicate_invoice_type_name = 'Duplicate ';
				$html2 = 'Copy</strong></td>
              </tr>
              <tr>
                <td align="left" width="55%" valign="middle"><strong>Invoice ID</strong></td>
                <td align="left" width="45%" valign="middle" style="padding-left:0px;">: '.$total.'</td>
              </tr>
			  <tr>
                <td align="left" valign="middle"><strong>Date</strong></td>
                <td align="left" valign="middle" style="padding-left:0px;">: '.$total.'</td>
              </tr>
			  <tr>
                <td align="left" valign="middle"><strong>Date of Supply</strong></td>
                <td align="left" valign="middle" style="padding-left:0px;">: '.$total.'</td>
              </tr>
			  <tr>
                <td align="left" valign="middle"><strong>Place of Supply</strong></td>
                <td align="left" valign="middle" style="padding-left:0px;">: '.$total.'</td>
              </tr>
            </table></td>
        </tr>
      </table></td>
  </tr>
  '.$total.'
  <tr>
    <td align="left" valign="top"><strong>Total Invoice Value in Words:</strong> '.$total.'</td>
  </tr>
  <tr>
    <td align="left" valign="top"><table align="left" width="50%" cellpadding="0" cellspacing="0" style="margin-left: 0px !important;">
	    <tr>
		  <td align="left" colspan="3"  height="40" valign="middle"><strong>Bank Account Details:-</strong></td>
        </tr>
        <tr>
          <td width="34%" align="left" valign="middle">Bank Name</td>
          <td width="2%" align="left" valign="middle">:</td>
          <td width="64%" align="left" valign="middle">HDFC Bank</td>
        </tr>
        <tr>
          <td align="left" valign="middle">Account Name</td>
          <td align="left" valign="middle">:</td>
          <td align="left" valign="middle">Urban Meat Company</td>
        </tr>
        <tr>
          <td align="left" valign="middle">Account Number</td>
          <td align="left" valign="middle">:</td>
          <td align="left" valign="middle">59258899999999</td>
        </tr>
        <tr>
          <td align="left" valign="middle">IFSC Code</td>
          <td align="left" valign="middle">:</td>
          <td align="left" valign="middle">HDFC0000729</td>
        </tr>
        <tr>
          <td align="left" valign="middle">Branch</td>
          <td align="left" valign="middle">:</td>
          <td align="left" valign="middle">Thudiyalur Branch</td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td align="left" valign="top"><table style="page-break-inside:avoid" align="left" width="100%" cellpadding="0" cellspacing="0">
  '.$total.'
  <tr>
    <td align="center" height="10">&nbsp;</td>
  </tr>
  <tr>
    <td align="right" valign="top"><table align="right" width="30%" border="0" bordercolor="#000000" cellpadding="0" cellspacing="0">
        <tr>
          <td align="right" valign="middle" ><strong>For Mezo Meat</strong></td>
        </tr>
        <tr>
          <td align="right" height="50" valign="bottom" style="padding-left:10px; vertical-align:bottom !important">Authorized Signatory</td>
        </tr>
      </table></td>
  </tr>
  </table></td>
  </tr>
</table></body>';

$original_invoice_html = $html1.$original_invoice_type_name.$html2;

$mpdf=new mPDF('c','A4','10','',0,0,31,25,-3,-1);

$mpdf->SetHTMLHeader('<table align="center" width="100%" border="0" cellspacing="0" cellpadding="0" style="margin-bottom:10px;">
<tr><td align="center" valign="top"><img src="images/invoice-header.jpg" /></td></tr>
</table>');

$mpdf->SetHTMLFooter('<table align="center" width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="center" valign="bottom"><img src="images/invoice-footer.jpg"/></td></tr>
</table>');

$mpdf->SetDisplayMode('fullpage');

$mpdf->shrink_tables_to_fit = 1;

$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
// LOAD a stylesheet

/*$mpdf->SetWatermarkImage('images/watermark.png', 0.5, '', 'D', 'P');
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.2;*/

$stylesheet = file_get_contents('mpdf/examples/mpdfstyletables.css');
$mpdf->WriteHTML($stylesheet,1);	// The parameter 1 tells that this is css/style only and no body/html/text
$mpdf->WriteHTML($table_border_color,1);
$mpdf->WriteHTML($original_invoice_html);

$mpdf->Output('uploads/'.$original_invoice_filepath,'F');


$duplicate_invoice_html = $html1.$duplicate_invoice_type_name.$html2;

$mpdf1=new mPDF('c','A4','10','',0,0,31,25,-3,-1);

$mpdf1->SetHTMLHeader('<table align="center" width="100%" border="0" cellspacing="0" cellpadding="0" style="margin-bottom:10px;">
<tr><td align="center" valign="top"><img src="images/invoice-header.jpg" /></td></tr>
</table>');

$mpdf1->SetHTMLFooter('<table align="center" width="100%" border="0" cellspacing="0" cellpadding="0">
<tr><td align="center" valign="bottom"><img src="images/invoice-footer.jpg"/></td></tr>
</table>');

$mpdf1->SetDisplayMode('fullpage');

$mpdf1->shrink_tables_to_fit = 1;

$mpdf1->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list

/*$mpdf1->SetWatermarkImage('images/watermark.png', 0.5, '', 'D', 'P');
$mpdf1->showWatermarkImage = true;
$mpdf1->watermarkImageAlpha = 0.2;*/

// LOAD a stylesheet
$stylesheet = file_get_contents('mpdf/examples/mpdfstyletables.css');
$mpdf1->WriteHTML($stylesheet,1);	// The parameter 1 tells that this is css/style only and no body/html/text
$mpdf1->WriteHTML($table_border_color,1);
$mpdf1->WriteHTML($duplicate_invoice_html);

$mpdf1->Output('uploads/'.$duplicate_invoice_filepath,'F');

?>