<?php
include "connect.php";
if (isset($_POST['submit'])) {
    extract($_POST);
    $source2 = $_FILES['img']['tmp_name'];
    $filename2 = $_FILES['img']['name'];
    $destination2 = "photos/" . $filename2;
    move_uploaded_file($source2, $destination2);

    $query="INSERT into categories values(null,'$nomCategories','$destination2 ')";
    mysqli_query($con,$query) or die ("erreue de requete");
    header("location:index.html");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="text" name="nomCategories">
        <input type="file" name="img">
        <button type="submit" name="submit">sifti</button>
    </form>
</body>
</html>