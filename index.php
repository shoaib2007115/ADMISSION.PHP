<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Admission Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 50px; }
        .form-card { max-width: 650px; margin: auto; padding: 30px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .hidden-field { display: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="card form-card">
        <h2 class="text-center mb-4">Student Admission</h2>
        
        <form action="controller/admission.php" method="POST">
            
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="Minimum 3 characters" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" name="phone" class="form-control" placeholder="11 digits minimum" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Date of Birth *</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Age *</label>
                    <input type="number" name="age" class="form-control" min="5" max="100" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Payment Gateway *</label>
                    <select id="paymentGateway" name="payment_gateway" class="form-select" required>
                        <option value="" selected disabled>Choose...</option>
                        <option value="cash">Cash</option>
                        <option value="bkash">bKash</option>
                    </select>
                </div>

                <div id="trxIdField" class="col-md-6 hidden-field">
                    <label class="form-label">bKash Transaction ID *</label>
                    <input type="text" id="trxInput" name="trx_id" class="form-control">
                </div>

                <div class="col-12 mt-4 text-center">
                    <button type="submit" class="btn btn-primary px-5">Submit Admission</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const gatewaySelect = document.getElementById('paymentGateway');
    const trxField = document.getElementById('trxIdField');
    const trxInput = document.getElementById('trxInput');

    gatewaySelect.addEventListener('change', function() {
        if (this.value === 'bkash') {
            trxField.style.display = 'block';
            trxInput.setAttribute('required', 'required');
        } else {
            trxField.style.display = 'none';
            trxInput.removeAttribute('required');
            trxInput.value = '';
        }
    });
</script>
</body>
</html>
