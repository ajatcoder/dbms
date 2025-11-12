<?php
include 'db.php';

// Get property ID from URL
if(!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch existing property
$result = mysqli_query($conn, "SELECT * FROM property WHERE id=$id");
if(mysqli_num_rows($result) == 0){
    die("Property not found.");
}

$property = mysqli_fetch_assoc($result);

// Handle form submission
if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image = $property['image']; // keep existing image by default

    // Handle new image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $img_name = time().'_'.$_FILES['image']['name'];
        $target_dir = "uploads/";

        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($img_name);

        if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
            // Delete old image if exists
            if($property['image'] && file_exists("uploads/".$property['image'])){
                unlink("uploads/".$property['image']);
            }
            $image = $img_name;
        }
    }

    // Update database
    $sql = "UPDATE property SET title='$title', price='$price', description='$description', image='$image' WHERE id=$id";

    if(mysqli_query($conn, $sql)){
        header("Location: dashboard.php");
        exit;
    } else {
        die("Update failed: ".mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Property</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            width: 50%;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2d3436;
        }
        #imgPreview {
            display: block;
            margin: 15px auto;
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<header>
    <h1>Edit Property</h1>
</header>

<div class="form-container">
    <form method="POST" enctype="multipart/form-data">
        <h2>Edit Property</h2>
        <input type="text" name="title" placeholder="Property Title" value="<?php echo htmlspecialchars($property['title']); ?>" required><br>
        <input type="text" name="price" placeholder="Price (₹)" value="<?php echo htmlspecialchars($property['price']); ?>" required><br>
        <textarea name="description" placeholder="Description" rows="5"><?php echo htmlspecialchars($property['description']); ?></textarea><br>
        <input type="file" name="image" id="imageInput" accept="image/*"><br>
        <?php if($property['image']){ ?>
            <img id="imgPreview" src="uploads/<?php echo $property['image']; ?>" alt="Property Image">
        <?php } else { ?>
            <img id="imgPreview" src="#" alt="Image Preview" style="display:none;">
        <?php } ?>
        <input type="submit" name="submit" value="Update Property">
    </form>
</div>

<script>
const imageInput = document.getElementById('imageInput');
const imgPreview = document.getElementById('imgPreview');

imageInput.addEventListener('change', function(){
    const file = this.files[0];
    if(file){
        imgPreview.style.display = "block";
        imgPreview.src = URL.createObjectURL(file);
    }
});
</script>
</body>
</html>
