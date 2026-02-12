<?php
if(isset($_POST["sand"])){

      $_name= trim ($_POST["nom"]);
      $_email= trim ($_POST["email"]);
      $_message= trim ($_POST["message"]);
      $_date = date("Y-m-d H:i:s");
    //   echo $_date;


    //   echo $_name. " __" . $_email . " __" .$_message;
        $new_ling = $_name. "-" . $_email . "-" . $_message . "-" . $_date . "\n"; 


     
  if($_name== "" || $_email=="" || $_message=="" ){

         echo "all fileds are required ";
        echo " <a href='index.php'>Go back</a> ";

   
    }else{

         file_put_contents("data.txt",$new_ling, FILE_APPEND);
         echo  "Your message has been send successfully.";
         echo "<a href='index.php'>Back</a>";
    }

     

}

?>