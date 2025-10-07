<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
    <form action="" method="POST">
        <input type="text" name="id" placeholder="user id"><br><br>
         <input type="text" name="username" placeholder="user names"><br><br>
         <input type="password" name="password" placeholder="user pin"><br><br>
         <button type="submit">send</button>
    </form>
</body>
</center>
</html>
<?php
include 'conn.php';
extract($_POST);
$sql="INSERT INTO study(username , password) VALUES('$username','$password')";
if($conn->query($sql)){
    echo "user inserted";
}
?>