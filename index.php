<?php
include 'db.php';

// Add new donor
if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $blood = $_POST['blood_group'];
  $age = $_POST['age'];
  $contact = $_POST['contact'];

  $insert = "INSERT INTO donors (name, email, blood_group, age, contact)
             VALUES ('$name','$email','$blood','$age','$contact')";
  mysqli_query($conn, $insert);
}

// Search donors
$search_query = "";
if(isset($_GET['search'])){
  $search = $_GET['search'];
  $search_query = "WHERE name LIKE '%$search%' OR blood_group LIKE '%$search%'";
}

$result = mysqli_query($conn, "SELECT * FROM donors $search_query");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blood Donation Management</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
    <h1><i class="fas fa-tint"></i> Blood Donation Management</h1>

    <!-- Add Donor Form -->
    <form method="POST" action="" class="add-form">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="blood_group" placeholder="Blood Group" required>
      <input type="number" name="age" placeholder="Age" required>
      <input type="text" name="contact" placeholder="Contact No" required>
      <button type="submit" name="submit"><i class="fas fa-user-plus"></i> Add Donor</button>
    </form>

    <!-- Search Bar -->
    <form method="GET" class="search-bar">
      <input type="text" name="search" placeholder="Search by Name or Blood Group" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
      <button type="submit"><i class="fas fa-search"></i> Search</button>
      <a href="index.php" class="reset"><i class="fas fa-sync"></i> Reset</a>
    </form>

    <!-- Registered Donors Table -->
    <h2>Registered Donors</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Blood Group</th>
        <th>Age</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Actions</th>
      </tr>
      <?php
      if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
          echo "<tr>
                  <td>".$row['id']."</td>
                  <td>".$row['name']."</td>
                  <td>".$row['blood_group']."</td>
                  <td>".$row['age']."</td>
                  <td>".$row['email']."</td>
                  <td>".$row['contact']."</td>
                  <td>
                    <a class='edit-btn' href='edit.php?id=".$row['id']."'><i class='fas fa-pencil-alt'></i></a>
                    <a class='delete-btn' href='delete.php?id=".$row['id']."' onclick=\"return confirm('Are you sure?');\"><i class='fas fa-trash'></i></a>
                  </td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='7'>No donors found</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>