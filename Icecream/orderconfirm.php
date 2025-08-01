<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ice Cream Payment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #d77bceb0;
    }
    .payment-form {
      max-width: 600px;
      margin: 50px auto;
      background: white;
      padding: 170px;
      border-radius: 50px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .form-header {
      text-align: center;
      font-weight: bold;
      font-size: 29px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="payment-form">
  <div class="form-header">🍦 IceCream Payment</div>

  
<!-- 
    <div class="text-center mt-4">
  <span class="badge bg-success fs-5 px-4 py-2">✅ Order Confirmed</span>
</div> -->
<div class="text-center mt-4">
  <img src="images/logo5.jpg" alt="Confirmed" width="80" class="d-block mx-auto mb-3">
  <button class="btn btn-success fs-4 px-5 py-3 rounded shadow">
     <a href="productbrowse.php?id=<?= $_GET['id'] ?>" class="btn btn-success fs-4 px-5 py-3 rounded shadow">
    Order Confirmed</a>
  </button>
</div>




  </form>
</div>


</body>
</html>