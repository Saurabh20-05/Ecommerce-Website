<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false)
{
    header("location:../shared/login.html");
    exit();
}

include_once "../shared/connection.php";

if(!isset($_GET['id']))
{
    header("location:view.php");
    exit();
}

$pid = (int)$_GET['id'];
$userid = (int)$_SESSION['userid'];

$query = "SELECT * FROM product WHERE pid = $pid AND owner = $userid";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0)
{
    header("location:view.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (float)$_POST['price'];
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    
    if(!empty($_FILES['pdt_img']['name']))
    {
        $source_path = $_FILES['pdt_img']['tmp_name'];
        $target = "../shared/images/".$_FILES['pdt_img']['name'];
        move_uploaded_file($source_path, $target);
        
        $update_query = "UPDATE product SET name='$name', price=$price, detail='$details', impath='$target' WHERE pid=$pid AND owner=$userid";
    }
    else
    {
        $update_query = "UPDATE product SET name='$name', price=$price, detail='$details' WHERE pid=$pid AND owner=$userid";
    }
    
    if(mysqli_query($conn, $update_query)) {
        header("location:view.php?edit=success");
    }
    else
    {
        header("location:edit_product.php?id=$pid&error=1");
    }
    exit();
}

include "menu.html";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Vendor Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body{
            background-color: #f8f9fc;
            color: #333;
            line-height: 1.6;
        }
        
        .dashboard-container{
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .dashboard-header{
            margin-bottom: 30px;
        }
        
        .dashboard-header h1{
            font-size: 28px;
            color: #2e384d;
            margin-bottom: 10px;
        }
        
        .dashboard-header p{
            color: #6c757d;
            font-size: 16px;
        }
        
        .card{
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .card-header{
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .card-header i{
            font-size: 24px;
            color: #4e73df;
            margin-right: 15px;
        }
        
        .card-header h2{
            font-size: 20px;
            color: #2e384d;
        }
        
        .form-group{
            margin-bottom: 20px;
        }
        
        .form-group label{
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2e384d;
        }
        
        .form-control{
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d3e2;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus{
            border-color: #4e73df;
            outline: none;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        textarea.form-control{
            min-height: 120px;
            resize: vertical;
        }
        
        .file-upload{
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-label{
            display: block;
            padding: 12px 15px;
            background-color: #f8f9fc;
            border: 1px dashed #d1d3e2;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload-label:hover{
            background-color: #eaecf4;
        }
        
        .file-upload input[type="file"]{
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-text{
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #6c757d;
        }
        
        .current-image{
            margin-top: 10px;
            text-align: center;
        }
        
        .current-image img{
            max-width: 200px;
            max-height: 200px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .btn-container{
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }
        
        .btn{
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .btn i{
            margin-right: 8px;
        }
        
        .btn-primary{
            background-color: #4e73df;
            color: white;
        }
        
        .btn-primary:hover{
            background-color: #2e59d9;
        }
        
        .btn-secondary{
            background-color: #858796;
            color: white;
        }
        
        .btn-secondary:hover{
            background-color: #717384;
        }
        
        .alert{
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .preview-container{
            margin-top: 20px;
            text-align: center;
            display: none;
        }
        
        .preview-image{
            max-width: 200px;
            max-height: 200px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

    </style>

</head>


<body>

    <div class="dashboard-container">

        <div class="dashboard-header">
            <h1>Edit Product</h1>
            <p>Update your product information</p>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i>
                <h2>Edit Product Details</h2>
            </div>
            
            <?php if(isset($_GET['error'])): ?>
            <div class="alert">
                <i class="fas fa-exclamation-circle"></i>
                Error updating product. Please try again.
            </div>

            <?php endif; ?>
            
            <form action="edit_product.php?id=<?php echo $pid; ?>" method="post" enctype="multipart/form-data" id="edit-form">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" class="form-control" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Product Price (₹)</label>
                    <input type="number" id="price" class="form-control" name="price" value="<?php echo $product['price']; ?>" min="0" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="details">Product Description</label>
                    <textarea id="details" class="form-control" name="details" required><?php echo htmlspecialchars($product['detail']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Current Image</label>
                    <div class="current-image">
                        <img src="<?php echo htmlspecialchars($product['impath']); ?>" alt="Current product image">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="pdt_img">Change Image (Optional)</label>
                    <div class="file-upload">
                        <label for="pdt_img" class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i> Choose New Image
                        </label>
                        <input type="file" id="pdt_img" name="pdt_img" accept=".jpg, .jpeg, .png">
                        <span class="file-upload-text">Supported formats: JPG, JPEG, PNG</span>
                    </div>
                    <div class="preview-container" id="image-preview">
                        <img src="" alt="Preview" class="preview-image" id="preview-img">
                    </div>
                </div>
                
                <div class="btn-container">
                    <a href="view.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

    </div>
    
    <script>

        document.addEventListener('DOMContentLoaded', function()
        {
            const fileInput = document.getElementById('pdt_img');
            const previewContainer = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');
            
            if (fileInput && previewContainer && previewImg)
            {
                fileInput.addEventListener('change', function(e){
                    if (this.files && this.files[0])
                    {
                        const reader = new FileReader();
                        
                        reader.onload = function(e){
                            previewImg.src = e.target.result;
                            previewContainer.style.display = 'block';
                        }
                        
                        reader.readAsDataURL(this.files[0]);
                    } 
                    else{
                        previewContainer.style.display = 'none';
                    }
                });
            }
            
            const editForm = document.getElementById('edit-form');
            if (editForm)
            {
                editForm.addEventListener('submit', function(e){
                    const name = document.getElementById('name').value.trim();
                    const price = document.getElementById('price').value;
                    const details = document.getElementById('details').value.trim();
                    
                    if (!name || !price || !details)
                    {
                        e.preventDefault();
                        alert('Please fill in all required fields');
                        return false;
                    }
                });
            }
        });

    </script>

</body>
</html> 