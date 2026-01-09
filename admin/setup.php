<?php
   define("PRICELIST", 1);
   define("LAYOUT", 2);
   define("THEME", 3);

   function test_input($data) {
      $data = trim($data);
      $data = stripslashes($data);
      $data = htmlspecialchars($data);
      return $data;
   }

   if($_SERVER["REQUEST_METHOD"] == "POST") {
      $formType = test_input($_POST["formType"]);
      if($formType === "upload") {
         $fileName = test_input($_POST["fileName"]);
         $uploadDir = '../upload/';
         $uploadFile = $uploadDir.$fileName;
         move_uploaded_file($_FILES["priceFile"]["tmp_name"], $uploadFile);
      } else if($formType === "layoutChange") {
         $newLayout = test_input($_POST["layout"]);
         $txt = "\$layout = ".$newLayout;
         changeConfig(LAYOUT, $txt);
      } else if($formType === "colourChange") {
         $newTheme = test_input($_POST["theme"]);
         $txt = "\$theme = ".$newTheme;
         changeConfig(THEME, $txt);
      } else if($formType === "priceListChange") {
         $newList = test_input($_POST["priceList"]);
         $txt = "\$priceList = ".$newList;
         changeConfig(PRICELIST, $txt);
      }
   }

   function changeConfig($change, $newTxt) {
      $configFile = fopen("config.php", "r+");
      $lineNo = 1;
      while(!feof($configFile)) {
         if($lineNo == $change) {
            fwrite($configFile, $newTxt, strlen($newTxt));
            break;
         }
         $lineNo++;
      }
      fclose($configFile);
   }


?>

