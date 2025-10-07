<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
        <table border="1">
            <tr>
            <th>id</th>
             <th>username</th>
             <th>password</th>
           </tr>
           <tr>
            <?php
            include 'conn.php';
            $select="SELECT * FROM study";
            $result=$conn->query($select);
            while($row=$result->fetch_object()){

          
            ?>
            <td><?php echo "$row->id";?></td>
            <td><?php echo "$row->username";?></td>
            <td><?php echo "$row->password";?></td>
            <td>
                <a href="update.php?id=<?php echo "$row->id";?>">update</a>
                <a href="delete.php?id=<?php echo "$row->id";?>">delete</a>
            </td>
           </tr>
           <?php    }?>
        </table>
    </center>
</body>
</html>