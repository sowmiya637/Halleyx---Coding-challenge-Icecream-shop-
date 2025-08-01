<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Portal Branding Settings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    #logoPreview {
      max-width: 150px;
      margin-top: 10px;
    }
    
  </style>
</head>
<!-- <body class="bg-light"> -->
  <body style="background-color: #ffc0cb;">

  <div class="container mt-5">
    <h2 class="mb-4">Customer Portal Branding Settings</h2>
    
    <!-- Logo Upload -->
    <div class="mb-4">
      <label for="logoUpload" class="form-label">Upload Logo</label>
      <input type="file" class="form-control" id="logoUpload" accept="image/*">
      <img id="logoPreview" src="#" alt="Logo Preview" class="d-none" />
    </div>

    <!-- Primary Color -->
    <div class="mb-4">
      <label for="primaryColor" class="form-label">Primary Color</label>
      <input type="color" class="form-control form-control-color" id="primaryColor" value="#ff6699" title="Choose your main color">
    </div>

    <!-- Secondary Color -->
    <div class="mb-4">
      <label for="secondaryColor" class="form-label">Secondary Color</label>
      <input type="color" class="form-control form-control-color" id="secondaryColor" value="#66ccff" title="Choose your accent color">
    </div>
    

    <!-- Font Selector -->
    <div class="mb-4">
      <label for="fontSelect" class="form-label">Font Family</label>
      <select class="form-select" id="fontSelect">
        <option value="Arial" selected>Arial</option>
        <option value="Verdana">Verdana</option>
        <option value="Times New Roman">Times New Roman</option>
        <option value="Courier New">Courier New</option>
        <option value="Georgia">Georgia</option>
      </select>

      
    <!-- </div>
<button class="btn btn-primary">Save Settings</button>
  </div>
  <div>
    <button class="btn btn-primary" href="/ICECREAM/home.php?id=10" role="button">Back to Home</a>
  </div> -->
  <!-- Save Settings Button -->
<div class="row mt-4">
  <!-- Save Settings Button -->
  <div class="col-md-2">
    <button class="btn btn-primary w-10" id="saveBtn">Save Settings</button>
  </div>

  <!-- Back to Home Button -->
  <div class="col-md-2">
    <a href="/ICECREAM/home.php?id=10" class="btn btn-primary w-10" role="button">Back to Home</a>
  </div>
</div>



  <script>
    // Logo Preview Function
    document.getElementById('logoUpload').addEventListener('change', function(event) {
      const [file] = event.target.files;
      const preview = document.getElementById('logoPreview');
      if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
      } else {
        preview.src = '#';
        preview.classList.add('d-none');
      }
    });
    document.querySelector('.btn.btn-primary').addEventListener('click', function() {
    alert("✅ Settings saved successfully!");
  });
  </script>
</body>
</html>
