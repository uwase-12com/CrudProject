<?php
include 'conn.php';
extract($_POST);
$update="UPDATE study SET username='$username',password='$password' WHERE id='$id'";
if($conn->query($update)){
    echo "user is updated";
}
else{
    echo "user is failed";
}
$id=$_GET['id'];
$select="SELECT * FROM study WHERE id='$id'";
$result=$conn->query($select);
$row=$result->fetch_object();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>

      <center>
    <h1 class="text-2xl text-orange-700 mt[40px]">update tasks</h1>
  <fieldset>
    <form method="POST">
        <input type="number"name="id"placeholder="user_id" value="<?php echo "$row->id"?>" hidden><br><br>
        <input type="text"name="name"placeholder="user_name"value="<?php echo "$row->username"?>"><br><br> 
        <input type="text"name="place"placeholder="user_pin"value="<?php echo "$row->password"?>"><br><br>
        <button type="submit"  class=" hover:bg-orange-900 hover:text-white mr-[90px]">update</button> 
    </form>
    </fieldset>
    </center>
</body>
</html>