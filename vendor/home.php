<?php

session_start();

if(!isset($_SESSION['login_status']) || $_SESSION['login_status'] == false){
    header("location:../shared/login.html");
    exit();
}

include "menu.html";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard - Add Product</title>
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
        
        .btn{
            background-color: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 12px 20px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn:hover{
            background-color: #2e59d9;
        }
        
        .btn i{
            margin-right: 8px;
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
        
        .form-footer{
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
        }
        
        .alert{
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .alert-success{
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error{
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert i{
            margin-right: 10px;
            font-size: 18px;
        }
        
        .alert-close{
            margin-left: auto;
            cursor: pointer;
            font-size: 18px;
        }

    </style>

</head>


<body>

    <div class="dashboard-container">

        <div class="dashboard-header">
            <h1>Vendor Dashboard</h1>
            <p>Welcome back, <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Vendor'; ?>! Add new products to your store.</p>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i>
                <h2>Add New Product</h2>
            </div>
            
            <?php if(isset($_GET['upload']) && $_GET['upload'] == 'success'): ?>
            <div class="alert alert-success" id="success-alert">
                <i class="fas fa-check-circle"></i>
                <span>Product uploaded successfully!</span>
                <span class="alert-close" onclick="document.getElementById('success-alert').style.display='none';">&times;</span>
            </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['upload']) && $_GET['upload'] == 'error'): ?>
            <div class="alert alert-error" id="error-alert">
                <i class="fas fa-exclamation-circle"></i>
                <span>Error uploading product. Please try again.</span>
                <span class="alert-close" onclick="document.getElementById('error-alert').style.display='none';">&times;</span>
            </div>
            <?php endif; ?>
            
            <form action="upload.php" method="post" enctype="multipart/form-data" id="product-form">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" class="form-control" placeholder="Enter product name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Product Price (₹)</label>
                    <input type="number" id="price" class="form-control" placeholder="Enter product price" name="price" min="0" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="details">Product Description</label>
                    <textarea id="details" class="form-control" placeholder="Enter product description" name="details" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="pdt_img">Product Image</label>
                    <div class="file-upload">
                        <label for="pdt_img" class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i> Choose Image
                        </label>
                        <input type="file" id="pdt_img" name="pdt_img" accept=".jpg, .jpeg, .png, .avif" required>
                        <span class="file-upload-text">Supported formats: JPG, JPEG, PNG</span>
                    </div>
                    <div class="preview-container" id="image-preview">
                        <img src="" alt="Preview" class="preview-image" id="preview-img">
                    </div>
                </div>
                
                <div class="form-footer">
                    <button type="submit" class="btn">
                        <i class="fas fa-upload"></i> Upload Product
                    </button>
                </div>
            </form>
        </div>

    </div>
    
    <script>

        document.addEventListener('DOMContentLoaded', function(){
            const fileInput = document.getElementById('pdt_img');
            const previewContainer = document.getElementById('image-preview');
            const previewImg = document.getElementById('preview-img');
            
            if (fileInput && previewContainer && previewImg){
                fileInput.addEventListener('change', function(e){
                    if (this.files && this.files[0]){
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
            
            const productForm = document.getElementById('product-form');
            if (productForm)
            {
                productForm.addEventListener('submit', function(e){
                    const name = document.getElementById('name').value.trim();
                    const price = document.getElementById('price').value;
                    const details = document.getElementById('details').value.trim();
                    const fileInput = document.getElementById('pdt_img');
                    
                    if (!name || !price || !details || !fileInput.files.length){
                        e.preventDefault();
                        alert('Please fill in all required fields');
                        return false;
                    }
                });
            }
            
            setTimeout(function(){
                const successAlert = document.getElementById('success-alert');
                const errorAlert = document.getElementById('error-alert');
                
                if (successAlert){
                    successAlert.style.display = 'none';
                }
                
                if (errorAlert){
                    errorAlert.style.display = 'none';
                }
            }, 5000);
        });

    </script>
    
</body>
</html>