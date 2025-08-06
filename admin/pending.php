<?php
session_start();
include_once '../php/connection.php';
include_once 'header.php';
if (isset($_POST["de"])) {
	$pro_id = $_POST["pro_id"];
	$sql = mysqli_query($conn, "DELETE from product where pro_id ='$pro_id'");
	if ($conn->query($sql) === true) {
		header("Location:manage-roduct.php");
	}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="../css/table.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>
<style>
	body{
		
		background: #C33764;
      background: -webkit-linear-gradient(to right, #1D2671, #C33764);
      background: linear-gradient(to right, #1D2671, #C33764);
	}
	.container {
		background-color: #ffffff;
		padding-left: 6%;
		border-radius: 8px;
		box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
	}

	h1 {
		margin-bottom: 20px;
		color: #333;
	}

	/* Table Controls */
	.table-controls {
		display: flex;
		justify-content: space-between;
		align-items: center;
		margin-bottom: 20px;
	}

	.entries select {
		padding: 5px;
		border-radius: 4px;
		border: 1px solid #ddd;
	}

	.search .input {
		padding: 5px;
		border-radius: 4px;
		border: 1px solid #ddd;
		width: 200px;
		color: #333;
	}
	.up {
    background-color: #6200ea;
    color: white;
    border: none;
	width: 30px;
	height: 30px;
    border-radius: 10px;
    cursor: pointer;
    transition: box-shadow 0.3s ease;
}

.up:hover {
    box-shadow: 0 0 0 10px rgba(98, 0, 234, 0); /* Creates a pulse effect */
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(98, 0, 234, 0.4);
    }
    100% {
        box-shadow: 0 0 0 20px rgba(98, 0, 234, 0);
    }
}

.del {
    background-color: red;
    color: white;
    border: none;
	width: 30px;
	height: 30px;
    border-radius: 10px;
    cursor: pointer;
    transition: box-shadow 0.3s ease;
}

.del:hover {
    box-shadow: 0 0 0 10px rgba(98, 0, 234, 0); /* Creates a pulse effect */
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(98, 0, 234, 0.4);
    }
    100% {
        box-shadow: 0 0 0 20px rgba(98, 0, 234, 0);
    }
}
</style>
<body>
	<div class="container">
		<h1></h1>
		<div class="table-controls">
			<div class="entries">		
			</div>
			<div class="search">
				<input type="text" id="myInput" class="input" onkeyup="myFunction()" placeholder="Search for names.." title="Type in a name">
			</div>
		</div>
		<table id="myTable">
			<thead>
				<tr>
					<th>S.NO</th>
					<th>Product Name</th>
					<th>Product Image</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>

				<?php $today = date("Y-m-d");
				 $query = mysqli_query($conn, "SELECT * FROM order_track where not DATE(update_date) ='$today' and not order_status='delivered' and not order_status='cancelled'");
				$cnt = 1;
				while ($row = mysqli_fetch_array($query)) {
					$id=$row['id'];
				$quer = mysqli_query($conn, "SELECT * FROM cart where id='$id'");
				while ($ro = mysqli_fetch_array($quer)) {
				?>
					<tr>
						<td><?php echo htmlentities($cnt); ?></td>
						<td><?php echo htmlentities($ro['laptop_name']); ?></td>
						<td><img src="<?php echo htmlentities($ro['laptop_image']); ?>" alt=""></td>
						<td>
							<form action="order status.php" method="post">
								<input type="hidden" name="id" value="<?php echo $row['id'] ?>">
								<input type="hidden" name="order_id" value="<?php echo $row['order_id'] ?>">
								<button type="submit" class="up"><i class="fa-solid fa-pen-to-square"></i></button>
							</form>
						</td>
					</tr>
				<?php $cnt = $cnt + 1;
				}} ?>

		</table>
	</div>
	</div>
	<script>
		function myFunction() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("myInput");
			filter = input.value.toUpperCase();
			table = document.getElementById("myTable");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[1];
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}
	</script>
</body>

</html>