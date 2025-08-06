<?php
include_once '../php/connection.php';
include 'header.php';

if (!isset($_POST['id']) || !isset($_SESSION['user_id'])) {
    die("Invalid request.");
}

$id = $_POST['id'];
$user = $_SESSION['user_id'];

$query = "SELECT * FROM cart WHERE id='$id'";
$pro = mysqli_query($conn, $query);
$row = mysqli_fetch_array($pro);

if (!$row) {
    die("Invoice data not found.");
}

$pr_query = "SELECT * FROM log WHERE log_id='$user'";
$pr = mysqli_query($conn, $pr_query);
$ro = mysqli_fetch_array($pr);
$user_data = mysqli_fetch_array($pr);
?>
<script language="javascript" type="text/javascript">
function f2() {
    window.close();
}
function f3() {
    window.print(); 
}
</script>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laptop Shop Invoice</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    <style>
    body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    padding: 20px;
    background: #C33764;
      background: -webkit-linear-gradient(to right, #1D2671, #C33764);
      background: linear-gradient(to right, #1D2671, #C33764);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.invoice-box {
    max-width: 800px;
    width: 100%;
    padding: 30px;
    border: 2px solid #007bff;
    border-radius: 12px;
    background-color: #ffffff;
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease-in-out;
}

.invoice-box:hover {
    transform: translateY(-5px);
}

.invoice-header {
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #007bff;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.invoice-details {
    margin-top: 20px;
    font-size: 16px;
    color: #333;
}

.invoice-details p {
    margin: 10px 0;
    font-weight: 500;
}

.invoice-details table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.invoice-details th,
.invoice-details td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

.invoice-details th {
    background-color: #007bff;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
}

.invoice-details tr:nth-child(even) {
    background-color: #f8f9fc;
}

.invoice-total {
    text-align: right;
    font-size: 20px;
    margin-top: 20px;
    font-weight: bold;
    color: #333;
}

.invoice-footer {
    text-align: center;
    font-size: 16px;
    color: #555;
    margin-top: 20px;
    border-top: 1px solid #ddd;
    padding-top: 15px;
    font-style: italic;
}

.pdf-button {
    display: block;
    width: 220px;
    margin: 20px auto;
    padding: 12px;
    background-color: #007bff;
    color: white;
    text-align: center;
    font-size: 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease-in-out, transform 0.2s ease-in-out;
}

.pdf-button:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

/* Responsive Design */
@media (max-width: 768px) {
    .invoice-box {
        padding: 20px;
    }

    .invoice-header {
        font-size: 24px;
    }

    .invoice-details table th,
    .invoice-details table td {
        padding: 10px;
        font-size: 14px;
    }

    .pdf-button {
        width: 100%;
        font-size: 16px;
        padding: 10px;
    }
}
    </style>
    <script>
 function generatePDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    doc.setFontSize(22);
    doc.text("Laptop Shop Invoice", 20, 20);
    
    doc.setFontSize(14);
    doc.text("Invoice No: <?php echo htmlspecialchars($row['id']); ?>", 20, 30);
    doc.text("Customer Name: <?php echo htmlspecialchars($ro['full']); ?>", 20, 40);
    doc.text("Date: <?php echo date('F d, Y'); ?>", 20, 50);
    doc.text("Address: <?php echo htmlspecialchars($ro['address'] . ', ' . $ro['city'] . ', ' . $ro['state']); ?>", 20, 60);
    
    doc.autoTable({
        startY: 70,
        head: [['Item', 'Quantity', 'Price', 'Total']],
        body: [
            ['<?php echo htmlspecialchars($row['laptop_name']); ?>', '<?php echo htmlspecialchars($row['qty']); ?>', '<?php echo htmlspecialchars($row['price']); ?>', '<?php echo htmlspecialchars($row['qty'] * $row['price']); ?>'],
            ['Tax (10%)', '', '', '<?php echo htmlspecialchars($row['GST']); ?>'],
            ['Grand Total', '', '', '<?php echo htmlspecialchars($row['total']); ?>']
        ]
    });
    
    let finalY = doc.lastAutoTable.finalY + 10;
    doc.text("Amount Due: <?php echo htmlspecialchars($row['total']); ?>", 20, finalY);
    doc.text("Payment Method: <?php echo htmlspecialchars($row['payment_method']); ?>", 20, finalY);
    doc.text("Payment Status: <?php echo htmlspecialchars($row['paymentstatus']); ?>", 20, finalY);
    doc.text("Authorized Signature:", 20, finalY + 30);
    doc.line(20, finalY + 35, 80, finalY + 35);
    doc.text("Thank you for shopping with us!", 20, finalY + 10);
    
    
    doc.save("<?php echo htmlspecialchars($ro['full']); ?>.pdf");
}
 </script>
</head>
<body>
    <div class="invoice-box">
        <div class="invoice-header">HMP Laptop Shop Invoice</div>
        <div class="invoice-details">
            <p><strong>Invoice No:</strong> <?php echo $row['id']; ?></p>
            <p><strong>Customer Name:</strong> <?php echo $ro['full']; ?></p>
            <p><strong>Date:</strong> <?php echo date('F d, Y'); ?></p>
            <p><strong>Address:</strong> <?php echo $ro['address'] . ', ' . $ro['city'] . ', ' . $ro['state']; ?></p>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
                <tr>
                    <td><?php echo $row['laptop_name']; ?></td>
                    <td><?php echo $row['qty']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['qty'] * $row['price']; ?></td>
                </tr>
                <tr>
                    <td colspan="3"><strong>Tax (10%)</strong></td>
                    <td><strong><?php echo $row['GST']; ?></strong></td>
                </tr>
                <tr>
                    <td colspan="3"><strong>Grand Total</strong></td>
                    <td><strong><?php echo $row['total']; ?></strong></td>
                </tr>
            </table>
        </div>
        <div class="invoice-total">Amount Due: <strong><?php echo $row['total']; ?></strong></div>
        <div class="invoice-total">Pament Method: <strong><?php echo $row['payment_method']; ?></strong></div>
        <div class="invoice-total">Payment Status: <strong>Sucessfull!!</strong></div>
        <button class="pdf-button" onclick="generatePDF()">Download PDF</button>
        <div class="invoice-footer">Thank you for shopping with us! If you have any questions, contact support@laptopshop.com</div>
    </div>
</body>
</html>
