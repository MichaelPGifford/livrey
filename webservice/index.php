<?php 


include('includes/config.php');
$response = array();




if(!empty($_POST))
{
      
            if($_POST['action'] == "insert_product_details")
            {
                
                $currentdatetime = date("Y-m-d h:i:s");
                $product_details = $_POST['var_details'];
                $product_details = str_replace("{", "", $product_details);
                $product_details = str_replace("}", "", $product_details);
                $varimgpath = "";
                
                
                
                if (!empty($_POST["var_image"]) &&  ($_POST['type'] == "manual")) {

                   // define('UPLOAD_DIR', 'prod/');
                    $img = $_POST['var_image'];
                    $img = str_replace('data:image/png;base64,', '', $img);
                    $img = str_replace(' ', '+', $img);
                    $data = base64_decode($img);
                    $filetemp = uniqid() . '.jpg';
                    $file = "../product_images/" . $filetemp;
                    $success = file_put_contents($file, $data);
                    $filename1 = $file;
                   // $filename1 = "http://livrey.com/".$filename1;
                    $filename2 = "http://livrey.com/product_images/".$filetemp;
                }
                else
                {
                    $filename1 = $_POST['var_image'];
                }
                
                 $insert_product = "INSERT INTO products 
                    (`product_title`,`product_price`,`product_image`,`product_desc`,`UPC`,`date`)
                    VALUES('".mysql_real_escape_string($_POST['var_title'])."',
                        '".$_POST['var_price']."',
                            '".$filename2."',
                                '".mysql_real_escape_string($product_details)."',
                                    '".$_POST['var_barcode']."','$currentdatetime') ";
                            
                            if(mysql_query($insert_product))
                            {
                                $response['success'] = '1';
                                $response['message'] = "Data sync successfully.";

                            }
                            else
                            {
                                $response['success'] = '0';
                                $response['message'] = 'Please enter valid details.';
                            }

                
            }
            
            echo json_encode($response);
        exit();
}

else
{ ?>

                  
<?php }

        

?>