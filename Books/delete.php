<?php
include '../Components/_dbconnect.php';

// DELETE LOGIC
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    $deleteSql = "DELETE FROM books WHERE Sr = $id";
    $deleteResult = mysqli_query($conn, $deleteSql);

    if ($deleteResult && mysqli_affected_rows($conn) > 0) {
        $msg = "deleted";
    } else {
        $msg = "error";
    }
}

// FETCH DATA
$query = "SELECT * FROM books";
$result = mysqli_query($conn, $query);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Library Database</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php include '../Components/_nav1.php'; ?>

<div class="container mt-4">

<?php
// MESSAGE DISPLAY
if (isset($msg)) {
    if ($msg == "deleted") {
        echo '<div class="alert alert-success">Book deleted successfully!</div>';
    } else {
        echo '<div class="alert alert-danger">Error deleting book!</div>';
    }
}
?>

<div class="card mt-2">
  <div class="card-header bg-dark text-white text-center">
    <h2>Library Database</h2>
  </div>

  <div class="card-body bg-dark text-white">
    <table class="table table-bordered text-center">
      
      <tr style="font-weight:bold;">
        <td>Sr.No</td>
        <td>Book Name</td>
        <td>Author</td>
        <td>Date</td>
        <td>Action</td>
      </tr>

      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      
      <tr>
        <td><?php echo $row['Sr']; ?></td>
        <td><?php echo $row['bookname']; ?></td>
        <td><?php echo $row['author']; ?></td>
        <td><?php echo $row['dt']; ?></td>
        
        <td>
          <a href="?delete_id=<?php echo $row['Sr']; ?>" 
             class="btn btn-danger btn-sm"
             onclick="return confirm('Are you sure you want to delete this book?');">
             Delete
          </a>
        </td>
      </tr>

      <?php } ?>

    </table>
  </div>
</div>

</div>

</body>
</html>