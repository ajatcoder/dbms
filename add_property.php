<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Handle image upload
    $image = NULL;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $img_name = time() . '_' . $_FILES['image']['name'];
        $target_dir = "uploads/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($img_name);

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $img_name;
        }
    }

    // Insert into database
    $sql = "INSERT INTO property (title, price, description, image) 
            VALUES ('$title', '$price', '$description', '$image')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Redirect to homepage
        exit;
    } else {
        die("Database insert failed: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Property</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Add New Property</h1>
</header>

<div class="form-container">
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Property Title" required><br>
        <input type="text" name="price" placeholder="Price (₹)" required><br>
        <textarea name="description" placeholder="Description" rows="5"></textarea><br>
        <input type="file" name="image" id="imageInput" accept="image/*"><br>
        <img id="imgPreview" src="#" alt="Image Preview" style="display:none;"><br>
        <input type="submit" name="submit" value="Add Property">
    </form>
</div>

<script>
const imageInput = document.getElementById('imageInput');
const imgPreview = document.getElementById('imgPreview');

imageInput.addEventListener('change', function(){
    const file = this.files[0];
    if (file){
        imgPreview.style.display = "block";
        imgPreview.src = URL.createObjectURL(file);
    } else {
        imgPreview.style.display = "none";
    }
});
</script>
</body>
</html>


