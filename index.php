<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM property ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Real Estate Listings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Real Estate Listings</h1>
    <a href="dashboard.php"><button>Admin Dashboard</button></a>
</header>

<div class="container grid">
    <?php
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="card">
            <?php if($row['image']){ ?>
                <img src="uploads/<?php echo $row['image']; ?>" alt="Property Image">
            <?php } else { ?>
                <img src="https://via.placeholder.com/400x200?text=No+Image" alt="No Image">
            <?php } ?>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <strong>Price: ₹<?php echo htmlspecialchars($row['price']); ?></strong>
            </div>
        </div>
    <?php
        }
    } else {
        echo "<p style='text-align:center;'>No properties available.</p>";
    }
    ?>
</div>
</body>
</html>


