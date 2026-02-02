<?php
//$pdfPath = 'example.pdf'; 
$pdfPath="../uploads/notice/".$_REQUEST['file'];
// Path to your PDF file
echo $pdfPath;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Viewer</title>
</head>
<body>
    <h1>PDF Viewer</h1>
    <embed src="<?php echo $pdfPath; ?>" width="100%" height="600px" type="application/pdf">
</body>
</html>