<?php
include'dbconnect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud operation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-primary {
            background: #007bff;
            color: #fff;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .btn-danger {
            background: #dc3545;
            color: #fff;
        }
        .btn-danger:hover {
            background: #a71d2a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        table th {
            background: #007bff;
            color: white;
        }
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
        table tr:hover {
            background: #f1f1f1;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
    </style>
</head>
<body>
   <div class="container">
    <h2>Book List</h2>
    <button class="btn btn-primary">
        <a href="user.php" style="color:white;">Add User</a>
    </button>
    <table>
        <thead>
            <tr>
                <th>Book_id</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Price</th>
                <th>Discounted Price</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql="select * from book";
            $result=mysqli_query($con,$sql);
            if($result){
                while($row=mysqli_fetch_assoc($result)){
                    $id=$row['book_id'];
                    $title=$row['title'];
                    $author=$row['author'];
                    $category=$row['category'];
                    $price=$row['price'];
                    $discountedPrice = $price;
                    if (strtolower($row['category']) == "fiction") {
        $discountedPrice = $price - ($price * 0.10);
    }
                    echo "<tr>
                        <td>$id</td>
                        <td>$title</td>
                        <td>$author</td>
                        <td>$category</td>
                        <td>$price</td>
                         <td>{$discountedPrice}</td>
                        <td>
                            <a href='update.php?updateid=$id' class='btn btn-primary'>Update</a>
                            <a href='delete.php?deleteid=$id' class='btn btn-danger'>Delete</a>
                        </td>
                    </tr>";
                }
            }
            ?>
        </tbody>
    </table>
   </div>
</body>
</html>
