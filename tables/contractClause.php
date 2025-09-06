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
	<title>ContractClause Table</title>
</head>

<body>
	<h1>ContractClause Table</h1>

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



	<form method="POST" action="contractClause.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Insert Values into ContractClauses</h2>
	<form method="POST" action="contractClause.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Clause ID: <input type="text" name="insClauseID"> <br /><br />
		Clause Type: <input type="text" name="insType"> <br /><br />
		Start Date (YYYY-MM-DD): <input type="text" name="insStart"> <br /><br />
		Expiration Date (YYYY-MM-DD): <input type="text" name="insExpiration"> <br /><br />
		Contract ID: <input type="text" name="insContractID"> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit"></p>
	</form>

	<hr />

	<h2>Update Clause Type in ContractClauses</h2>
	<p>The values are case sensitive and if you enter in the wrong case, the update statement will not do anything.</p>

	<form method="POST" action="contractClause.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">
		Clause ID: <input type="text" name="clause_id"> <br /><br />
		New Clause Type: <input type="text" name="clause_type"> <br /><br />

		<input type="submit" value="Update" name="updateSubmit"></p>
	</form>

	<hr />

	<h2>Count the Tuples in ContractClauses</h2>
	<form method="GET" action="contractClause.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples"></p>
	</form>

	<hr />

	<h2>Display Tuples in ContractClauses</h2>
	<form method="GET" action="contractClause.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>


	<?php
	// The following code will be parsed as PHP


	function printResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table ContractClauses:<br>";
		echo "<table>";
		echo "<tr><th>Clause ID</th><th>Clause Type</th><th>Start Date</th><th>Expiration Date</th><th>Contract ID</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["CLAUSE_ID"] . "</td><td>" . $row["CLAUSE_TYPE"] . "</td><td>" . $row["START_DATE"] . "</td><td>" . $row["EXPIRATION_DATE"] . "</td><td>" . $row["CONTRACT_ID"] . "</td></tr>"; //or just use "echo $row[0]"
		}

		echo "</table>";
	}

	function handleUpdateRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['clause_id'],
			":bind2" => $_POST['clause_type']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE ContractClauses SET clause_type= :bind2 WHERE clause_id=:bind1", $alltuples);
		oci_commit($db_conn);
	}


	// Removes all tuples if table already created, otherwise create table.
	function handleResetRequest()
	{
		global $db_conn;

		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest

		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'CONTRACTCLAUSES'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM ContractClauses WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE ContractClauses (clause_id int PRIMARY KEY, clause_type varchar(100), start_date date, expiration_date date, contract_id int NOT NULL, FOREIGN KEY (contract_id) REFERENCES Contracts(contract_id) ON DELETE CASCADE)");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insClauseID'],
			":bind2" => $_POST['insType'],
			":bind3" => $_POST['insStart'],
			":bind4" => $_POST['insExpiration'],
			":bind5" => $_POST['insContractID']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into ContractClauses values (:bind1, :bind2, TO_DATE(:bind3, 'YYYY-MM-DD'), TO_DATE(:bind4, 'YYYY-MM-DD'), :bind5)", $alltuples);
		// LEARNED TO USE TO_DATE from https://www.beekeeperstudio.io/blog/how-to-insert-date-in-sql/
		oci_commit($db_conn);
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM ContractClauses");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in ContractClauses: " . $row[0] . "<br>";
		}
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM ContractClauses");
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
