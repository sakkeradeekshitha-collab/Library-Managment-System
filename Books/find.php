<?php include '../Components/_nav1.php'; ?>

<?php
$found = false;
$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../Components/_dbconnect.php';

    // sanitize input
    $bookname = mysqli_real_escape_string($conn, $_POST["bookname"]);
    $author = mysqli_real_escape_string($conn, $_POST["author"]);

    $sql = "SELECT * FROM books WHERE bookname='$bookname' AND author='$author'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        $found = true;
    } else {
        $error = true;
    }
}
?>

<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php
if ($found) {
    echo '<div class="alert alert-success">
          <strong>Book is Available</strong>
          </div>';
}

if ($error) {
    echo '<div class="alert alert-danger">
          <strong>Book Not Available</strong>
          </div>';
}
?>

<div style="margin-top: 25px;" class="container">
<h1 class="text-center">Find Book</h1>

<div class="container my-4">
    <form action="" method="post">
        
        <div class="form-group">
            <label class="form-label"><b>Book Name</b></label>
            <input type="text" class="form-control" name="bookname" required>
        </div>

        <div class="form-group">
            <label class="form-label"><b>Author</b></label>
            <input type="text" class="form-control" name="author" required>
        </div>
        
        <button style="margin-top: 20px;" type="submit" class="btn btn-primary">
            Find Book
        </button>
    </form>
</div>
</div>

</body>
</html>