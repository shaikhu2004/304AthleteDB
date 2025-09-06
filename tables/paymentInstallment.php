<?php
// The preceding tag tells the web server to parse the following text as PHP
// rather than HTML (the default)

// The following 3 lines allow PHP errors to be displayed along with the page
// content. Delete or comment out this block when it's no longer needed.
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once("../dbConnect.php");
?>

<html>
	<head>
		<title>PaymentInstallation Table</title>
	</head>
	
	<body>
		<h1>PaymentInstallation Table</h1>
	
	
	<h2>Other Tables</h2>
	<a href="../home.html"> <button>Home Page</button> </a>


	<div class=“buttons-container1”>
        <a href="athlete.php">
            <button>Athlete</button>
        </a>

		<a href="displayTable.php">
            <button>Display Table</button>
        </a>
    
        <a href="wins.php">
            <button>Wins</button>
        </a>

        <a href="award.php">
            <button>Award</button>
        </a>

        <a href="awardType.php">
            <button>AwardType</button>
        </a>

        <a href="triggers.php">
            <button>Triggers</button>
        </a>
    </div>

    <div class=“buttons-container2”>
        <a href="playsFor.php">
            <button>Plays For</button>
        </a>

        <a href="team.php">
            <button>Team</button>
        </a>

        <a href="sponsoringCompany.php">
            <button>Sponsoring Company</button>
        </a>
    </div>

    
    <div class=“buttons-container3”>
        <a href="agents.php">
            <button>Agents</button>
        </a>

        <a href="agencyBranch.php">
            <button>Agency Branch</button>
        </a>
    </div>

    <div class=“buttons-container4”>
        <a href="contracts.php">
            <button>Contracts</button>
        </a>

        <a href="endorsementContracts.php">
            <button>Endorsement Contracts</button>
        </a>

        <a href="teamContracts.php">
            <button>Team Contracts</button>
        </a>
    </div>

    <div class="buttons-container5">
        <a href="contractClause.php">
            <button>Contract Clause</button>
        </a>

        <a href="paymentInstallment.php">
            <button>Payment Installment</button>
        </a>

    </div>

	<h2>Reset</h2>
	<p>If you wish to reset the table press on the reset button. If this is the first time you're running this page, you MUST use reset</p>



	<form method="POST" action="paymentInstallment.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Insert Values into PaymentInstallments</h2>
	<form method="POST" action="paymentInstallment.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Contract ID: <input type="text" name="insContractID"> <br /><br />
		Installment Number: <input type="text" name="insInstallment"> <br /><br />
		Due Date(YYYY-MM-DD): <input type="text" name="insDate"> <br /><br />
		Amount: <input type="text" name="insAmount"> <br /><br />
		Currency Type: <input type="text" name="insCurrency"> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit"></p>
	</form>

	<hr />

	<h2>Update Amount in PaymentInstallments</h2>
	<p>The values are case sensitive and if you enter in the wrong case, the update statement will not do anything.</p>

	<form method="POST" action="paymentInstallment.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">
		Contract ID: <input type="text" name="contract_id"> <br /><br />
		New Amount: <input type="text" name="amount"> <br /><br />

		<input type="submit" value="Update" name="updateSubmit"></p>
	</form>

	<hr />

	<h2>Count the Tuples in DemoTable</h2>
	<form method="GET" action="paymentInstallment.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples"></p>
	</form>

	<hr />

	<h2>Display Tuples in DemoTable</h2>
	<form method="GET" action="paymentInstallment.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>


	<?php
	// The following code will be parsed as PHP


	function printResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table PaymentInstallments:<br>";
		echo "<table>";
		echo "<tr><th>Contract ID</th><th>Installment Number</th><th>Due Date</th><th>Amount</th><th>Currency Type</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["CONTRACT_ID"] . "</td><td>" . $row["INSTALLMENT_NUMBER"] . "</td><td>" . $row["DUE_DATE"] . "</td><td>" . $row["AMOUNT"] . "</td><td>" . $row["CURRENCY_TYPE"] . "</td></tr>"; //or just use "echo $row[0]"
		}

		echo "</table>";
	}

	function handleUpdateRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['contract_id'],
			":bind2" => $_POST['amount']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE PaymentInstallments SET amount= :bind2 WHERE contract_id=:bind1", $alltuples);
		oci_commit($db_conn);
	}


	// Removes all tuples if table already created, otherwise create table.
	function handleResetRequest()
	{
		global $db_conn;

		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest

		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'PAYMENTINSTALLMENTS'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM PAYMENTINSTALLMENTS WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE PaymentInstallments (contract_id int, installment_number int, due_date date, amount decimal, currency_type varchar(200), PRIMARY KEY(contract_id, installment_number), FOREIGN KEY (contract_id) REFERENCES Contracts(contract_id) ON DELETE CASCADE)");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insContractID'],
			":bind2" => $_POST['insInstallment'],
			":bind3" => $_POST['insDate'],
			":bind4" => $_POST['insAmount'],
			":bind5" => $_POST['insCurrency'],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into PaymentInstallments values (:bind1, :bind2, TO_DATE(:bind3, 'YYYY-MM-DD'), :bind4, :bind5)", $alltuples);
		// LEARNED TO USE TO_DATE from https://www.beekeeperstudio.io/blog/how-to-insert-date-in-sql/
		oci_commit($db_conn);
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM PaymentInstallments");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in PaymentInstallments: " . $row[0] . "<br>";
		}
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM PaymentInstallments");
		printResult($result);
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('resetTablesRequest', $_POST)) {
				handleResetRequest();
			} else if (array_key_exists('updateQueryRequest', $_POST)) {
				handleUpdateRequest();
			} else if (array_key_exists('insertQueryRequest', $_POST)) {
				handleInsertRequest();
			}

			disconnectFromDB();
		}
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('countTuples', $_GET)) {
				handleCountRequest();
			} elseif (array_key_exists('displayTuples', $_GET)) {
				handleDisplayRequest();
			}

			disconnectFromDB();
		}
	}

	if (isset($_POST['reset']) || isset($_POST['updateSubmit']) || isset($_POST['insertSubmit'])) {
		handlePOSTRequest();
	} else if (isset($_GET['countTupleRequest']) || isset($_GET['displayTuplesRequest'])) {
		handleGETRequest();
	}

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
