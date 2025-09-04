<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Payslip</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0" align="center" text-center>Employee Payslip</h4>
        </div>
        <div class="card-body">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $name = $_POST['name'];
                $daysWorked = $_POST['daysWorked'];
                $dailyRate = $_POST['dailyRate'];
                $cashAdvance = $_POST['cashAdvance'];

                
                $grossPay = $daysWorked * $dailyRate;
                $tax = $grossPay * 0.02;
                $sss = $grossPay * 0.015;
                $pagibig = 50; 
                $totalDeductions = $tax + $sss + $pagibig + $cashAdvance;
                $netPay = $grossPay - $totalDeductions;
            } else {
                echo "<div class='alert alert-danger'>NO DATA RECEIVED.</div>";
                exit;
            }
            ?>
            
            <ul class="list-group">
                <li class="list-group-item"><strong>Employee Name:</strong> <?=$name?></li>
                <li class="list-group-item"><strong>Total Days Worked:</strong> <?=$daysWorked?></li>
                <li class="list-group-item"><strong>Daily Rate:</strong> ₱<?=number_format($dailyRate,2)?></li>
                <li class="list-group-item"><strong>Gross Pay:</strong> ₱<?=number_format($grossPay,2)?></li>
                <li class="list-group-item"><strong>Tax (2%):</strong> ₱<?=number_format($tax,2)?></li>
                <li class="list-group-item"><strong>SSS (1.5%):</strong> ₱<?=number_format($sss,2)?></li>
                <li class="list-group-item"><strong>Pag-IBIG:</strong> ₱<?=number_format($pagibig,2)?></li>
                <li class="list-group-item"><strong>Cash Advance:</strong> ₱<?=number_format($cashAdvance,2)?></li>
                <li class="list-group-item bg-light"><strong>Total Deductions:</strong> ₱<?=number_format($totalDeductions,2)?></li>
                <li class="list-group-item bg-success text-white"><strong>Net Pay:</strong> ₱<?=number_format($netPay,2)?></li>
            </ul>

            <div class="mt-4">
                <a href="payroll.php" class="btn btn-secondary" text-center>Back</a>
                <button onclick="window.print()" class="btn btn-success" text-center>Print Payslip</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>