<?php
include 'dbconnect.php';
$id=$_GET['updateid'];
if(isset($_POST['submit'])){
    $title=$_POST['title'];
    $author=$_POST['author'];
    $category=$_POST['category'];
    $price=$_POST['price'];
    $sql="update book set book_id=$id ,title='$title',author='$author',category='$category',price='$price' where book_id=$id";
    $result=mysqli_query($con,$sql);
   if($result){
    echo"Data updated succesfully";
   }
   else{
    die(mysqli_error($con));
   }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Crud operation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            padding: 25px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }
        input:focus {
            border-color: #007bff;
            outline: none;
        }
        .btn {
            width: 100%;
            padding: 10px;
            background: #007bff;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
  </head>
  <body>
    <div class="container">
        <h2>update Book</h2>
        <form method="post">
            <div class="form-group">
                <label>Book Title:</label>
                <input type="text" name="title" placeholder="Enter book name" required>
            </div>
            <div class="form-group">
                <label>Author:</label>
                <input type="text" name="author" placeholder="Enter author name" required>
            </div>
            <div class="form-group">
                <label>Book Category:</label>
                <input type="text" name="category" placeholder="Enter category name" required>
            </div>
            <div class="form-group">
                <label>Book Price:</label>
                <input type="number" name="price" placeholder="Enter price of book" required>
            </div>
            <button type="submit" class="btn" name="submit">Update</button>
        </form>
    </div>
  </body>
</html>
