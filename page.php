<?php
if(isset($_POST["sand"])){

      $name= trim ($_POST["nom"]);
      $email= trim ($_POST["email"]);
      $message= trim ($_POST["message"]);
      $date = date("Y-m-d H:i:s");
    //   echo $_date;


    //   echo $_name. " __" . $_email . " __" .$_message;
        $new_ling = $name. "-" . $email . "-" . $message . "-" . $date . "\n"; 


     
  if($name== "" || $email=="" || $message=="" ){

         echo "all fileds are required ";
        echo " <a href='index.php'>Go back</a> ";

   
    }else{

         file_put_contents("data.txt",$new_ling, FILE_APPEND);
         echo  "Your message has been send successfully.";
         echo "<a href='index.php'>Back</a>";
    }

     

}

?>