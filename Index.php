<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income & Expenditure Tracker</title>
    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: #f9f9f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .profit {
            color: green;
        }
        .loss {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="text-center mb-4">Income & Expenditure Tracker</h2>
    
        <!-- Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="post" action="save.php" class="row g-3">
                <div class= "col-md-4">
                       <input type="text"  name="name" class="form-control" placeholder="Name" required></div>
                 
                <div class= "col-md-3">
                   <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required></div>

                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" required>
                </div>
                
                <div class="col-md-2">
                    <select name="type" class="form-select" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Add Entry</button>
                </div>
            </form>
    </div> 
    </div>

    <!-- Filter by Date -->
     <form method="get" class="row g-3 mb-4">
        <div class="col-md-5">
            <input type="date" name="from" class="form-control" value="<?$_GET['from'] ?? '' ?>">
        </div>
        <div class="col-md-5">
            <input type="date" name="to" class="form-control" value="<?$_GET['to'] ?? '' ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-dark w-100">Filter</button>
        </div>
    </form>
<?php



$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$query = "SELECT * FROM records";
if ($from && $to) {
    $query .= " WHERE date BETWEEN '$from' AND '$to'";
}
$query .= " ORDER BY date DESC";
$result = $conn->query($query);

$incomeTotal = 0;
$expenseTotal = 0;
?>

<!-- Records Table -->
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Type</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()):  ?>
                <tr>
                    <td><?= $row['date'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= ucfirst($row['type']) ?></td>
                    <td>   
                        <?php 
                        if ($row['type'] === 'income'){ 
                            $incomeTotal += $row['amount']; 
                            echo '<span class="text-success">+ ' . number_format($row['amount'], 2) . '</span>';
                        } else { 
                            $expenseTotal += $row['amount']; 
                            echo '<span class="text-dander">- ' . number_format($row['amount'], 2) . '</span>';
                        }
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        <table>
        </div>

        <!-- Summary -->
         <div class="row text-center mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                    <h5>Total Income</h5>
                    <p class="text success fw-bold">¢ <?= number_format($incomeTotal, 2) ?></p>
                </div>
            </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                    <h5>Total Expense</h5>
                    <p class="loss">- <?= number_format($expenseTotal, 2) ?></p>
                </div>
            </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                    <h5>Profit / Loss</h5>
                    <?php $balance = $incomeTotal - $expenseTotal; ?>
                    <p class="fw-bold <?= $balance >= 0 ? 'profit' : 'loss' ?>">
                        <?= $balance >= 0 ? 'Profit: ¢ ' : 'Loss: ¢ ' ?><?= number_format(abs($balance), 2) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
</body>
</html>
<?php $conn->close(); ?>