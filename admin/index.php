<?php ?>
<html>
<head>
</head>
<body>
<form action="setup.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="formType" value="upload">
<input type="text" id="fileName" name="fileName">
<iput type="file" id="priceFile" name="priceFile">
<input type="button" value="Save file" id="saveButton">
</form>
<form action="setup.php" method="post">
<input type="hidden"  name="formType" value="layoutChange">
<select name="layout">
<?php //Read list of files from CSS/layouts ?>
</select>
<input type="button" value="Save list change">
</form>
<form action="setup.php" method="post">
<input type="hidden"  name="formType" value="colourChange">
<select name="theme">
<?php //Read list of files from CSS/colours ?>
</select>
<input type="button" value="Save list change">
</form>
<form action="setup.php" method="post">
<input type="hidden"  name="formType" value="priceListChange">
<select name="priceList">
<?php
   //Read list of files from upload
   $dir = "upload";
   $files = scandir($dir);
   foreach($key as $val) {
      if($val === '.' || $val === '..') { continue; }
      if(is_file("$dir/$val")) { echo "<option value='$val'>$val</option>"; }
   }
?>
</select>
<input type="button" value="Save list change">
</form>
</body>
</html>
