<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

// Handle Delete request
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    // Get property to delete image file
    $prop = mysqli_query($conn, "SELECT * FROM property WHERE id=$id");
    $data = mysqli_fetch_assoc($prop);

    if($data['image'] && file_exists("uploads/".$data['image'])){
        unlink("uploads/".$data['image']); // Delete image file
    }

    // Delete from database
    mysqli_query($conn, "DELETE FROM property WHERE id=$id");

    // Redirect to refresh
    header("Location: dashboard.php");
    exit;
}

// Fetch all properties
$result = mysqli_query($conn, "SELECT * FROM property ORDER BY id DESC");
if(!$result){
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px auto;
            width: 90%;
        }
        .dashboard-header button {
            background: #00b894;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .dashboard-header button:hover {
            background: #55efc4;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            width: 90%;
            margin: 0 auto 40px auto;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.2s;
        }
        .card:hover { transform: scale(1.02); }
        .card img { width: 100%; height: 200px; object-fit: cover; }
        .card-body { padding: 15px; }
        .card-body h3 { margin: 0; color: #2d3436; }
        .card-body p { color: #636e72; }
        .card-body strong { display: block; margin-top: 10px; }
        .card-body button {
            margin-top: 10px;
            margin-right: 5px;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .edit-btn { background: #0984e3; color: white; }
        .edit-btn:hover { background: #74b9ff; }
        .delete-btn { background: #d63031; color: white; }
        .delete-btn:hover { background: #ff7675; }
    </style>
</head>
<body>
<header>
    <h1 style="text-align:center; padding:20px; background:#2d3436; color:white;">Admin Dashboard</h1>
</header>

<div class="dashboard-header">
    <h2>Manage Properties</h2>
    <a href="add_property.php"><button>Add New Property</button></a>
</div>

<div class="grid">
    <?php
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="card">
            <?php if($row['image']) { ?>
                <img src="uploads/<?php echo $row['image']; ?>" alt="Property Image">
            <?php } else { ?>
                <img src="https://via.placeholder.com/400x200?text=No+Image" alt="No Image">
            <?php } ?>
            <div class="card-body">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <strong>Price: ₹<?php echo htmlspecialchars($row['price']); ?></strong>
                <div>
                    <a href="edit_property.php?id=<?php echo $row['id']; ?>">
                        <button class="edit-btn">Edit</button>
                    </a>
                    <a href="dashboard.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this property?');">
                        <button class="delete-btn">Delete</button>
                    </a>
                </div>
            </div>
        </div>
    <?php
        }
    } else {
        echo "<p style='text-align:center; width:100%;'>No properties found.</p>";
    }
    ?>
</div>
</body>
</html>


