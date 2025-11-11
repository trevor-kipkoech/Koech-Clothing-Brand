<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koech Brand | Checkout</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
    .checkout-container {
      max-width: 900px;
      margin: 50px auto;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .checkout-header {
      text-align: center;
      margin-bottom: 30px;
    }
    .checkout-header h2 {
      font-weight: 700;
      color: #222;
    }
    .btn-checkout {
      background-color: #000;
      color: #fff;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-checkout:hover {
      background-color: #333;
    }
    .summary-box {
      background: #f4f4f4;
      border-radius: 10px;
      padding: 20px;
    }
    .summary-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <div class="checkout-container">
    <div class="checkout-header">
      <h2>Koech Brand Checkout</h2>
      <p>Complete your purchase securely</p>
    </div>

    <div class="row">
      <!-- Billing Info -->
      <div class="col-md-7">
        <h5>Billing Details</h5>
        <form id="checkoutForm">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="tel" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Address</label>
            <textarea class="form-control" rows="3" required></textarea>
          </div>

          <h5>Payment Method</h5>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment" id="cod" checked>
            <label class="form-check-label" for="cod">Cash on Delivery</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="payment" id="card">
            <label class="form-check-label" for="card">Credit / Debit Card</label>
          </div>

          <button type="submit" class="btn btn-checkout btn-block mt-4">Place Order</button>
        </form>
      </div>

      <!-- Order Summary -->
      <div class="col-md-5">
        <h5>Order Summary</h5>
        <div class="summary-box">
          <div class="summary-item">
            <span>T-Shirt (Koech Classic)</span>
            <span>Ksh 1,200</span>
          </div>
          <div class="summary-item">
            <span>Sneakers (Black)</span>
            <span>Ksh 3,500</span>
          </div>
          <hr>
          <div class="summary-item font-weight-bold">
            <span>Total</span>
            <span>Ksh 4,700</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
      e.preventDefault();
      alert("✅ Order placed successfully! Thank you for shopping with Koech Brand.");
      this.reset();
    });
  </script>

</body>
</html>
