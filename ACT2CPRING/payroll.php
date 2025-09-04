<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Payslip Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Employee Details</h4>
        </div>
        <div class="card-body">
            <form action="payslip.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Employee Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Days Worked</label>
                    <input type="number" name="daysWorked" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">(₱)Daily Rate</label>
                    <input type="number" name="dailyRate" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">(₱)Cash Advance</label>
                    <input type="number" name="cashAdvance" class="form-control" value="0"> 
                </div>

                <button type="submit" class="btn btn-success">Generate Payslip</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>