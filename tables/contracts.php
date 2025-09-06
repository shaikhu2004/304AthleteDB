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
	<title>Contracts Table</title>
	<link rel="stylesheet" href="../stylesheet.css">
</head>

<body>
	<h1>Contracts Table</h1>
	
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



	<form method="POST" action="contracts.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Insert Values into Contracts</h2>
	<form method="POST" action="contracts.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Contract ID: <input type="text" name="insID"> <br /><br />
		Status: <input type="text" name="insStatus"> <br /><br />
		Duration in Days: <input type="text" name="insDuration"> <br /><br />
		Guaranteed Amount: <input type="text" name="insAmount"> <br /><br />
		Signing Date (YYYY-MM-DD): <input type="text" name="insSD"> <br /><br />
		Athlete ID: <input type="text" name="insAthleteID"> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit"></p>
	</form>

	<hr />

	<h2>Update Status in Contracts</h2>
	<p>The values are case sensitive and if you enter in the wrong case, the update statement will not do anything.</p>

	<form method="POST" action="contracts.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">
		Contract ID: <input type="text" name="contract_id"> <br /><br />
		Status: <input type="text" name="status"> <br /><br />

		<input type="submit" value="Update" name="updateSubmit"></p>
	</form>

	<hr />

	<h2>Group Contracts and Apply Aggregate Function</h2>
	<form method="GET" action="contracts.php">
		<input type="hidden" name="aggregateRequest" value="true">

		<label for="group_attribute">Group by:</label>
		<select name="group_attribute" id="group_attribute" required>
			<option value="STATUS">Status</option>
			<option value="DURATION_IN_DAYS">Duration in Days</option>
			<option value="GUARANTEED_AMOUNT">Guaranteed Amount</option>
			<option value="SIGNING_DATE">Signing Date</option>
        	<option value="ATHLETE_ID">Athlete ID</option>
		</select>
		<br><br>

		<label for="agg_function">Aggregate Function:</label>
		<select name="agg_function" id="agg_function" required>
			<option value="COUNT">COUNT</option>
			<option value="SUM">SUM</option>
			<option value="AVG">AVG</option>
			<option value="MIN">MIN</option>
			<option value="MAX">MAX</option>
		</select>
		<br><br>

		<label for="agg_column">Column to Aggregate:</label>
		<select name="agg_column" id="agg_column" required>
			 <option value="DURATION_IN_DAYS">Duration in Days</option>
			<option value="GUARANTEED_AMOUNT">Guaranteed Amount</option>
			<option value="ATHLETE_ID">Athlete ID</option>
		</select>
		<br><br>

		<h3>HAVING Condition</h3>
		<label for="having_function">HAVING Aggregate Function:</label>
		<select name="having_function" id="having_function">
			<option value="COUNT">COUNT</option>
			<option value="SUM">SUM</option>
			<option value="AVG">AVG</option>
			<option value="MIN">MIN</option>
			<option value="MAX">MAX</option>
		</select>
		<br><br>

		<label for="having_column">Column:</label>
		<select name="having_column" id="having_column" required>
			 <option value="DURATION_IN_DAYS">Duration in Days</option>
			<option value="GUARANTEED_AMOUNT">Guaranteed Amount</option>
			<option value="ATHLETE_ID">Athlete ID</option>
		</select>
		<br><br>

		<label for="having_operator">Operator:</label>
		<select name="having_operator" id="having_operator">
			<option value=">">></option>
			<option value="<"><</option>
			<option value="=">=</option>
			<option value=">=">>=</option>
			<option value="<="><=</option>
		</select>
		<br><br>

		<label for="having_value">Value:</label>
		<input type="number" name="having_value" id="having_value" step="any">
		<br><br>

		<input type="submit" value="Group and Aggregate">
	</form>

	<?php
		if (isset($_GET['aggregateRequest'])) {
			handleGETRequest();
		}
	?>

	<hr />

	
	<h2>Show each unique value of the chosen attribute (like Status), along with the average (or chosen aggregate) of another column (like Guaranteed Amount),
		but only for those groups where that attribute appears in more than one contract. (Nested Aggregation with Group By)</h2>
    <form method="GET" action="contracts.php">
        <input type="hidden" name="nestedAggregateRequest" value="true">

        <label for="group_attribute">Group By Attribute:</label>
        <select name="group_attribute" required>
            <option value="STATUS">Status</option>
			<option value="DURATION_IN_DAYS">Duration in Days</option>
            <option value="GUARANTEED_AMOUNT">Guaranteed Amount</option>
            <option value="ATHLETE_ID">Athlete ID</option>
        </select><br><br>

        <label for="agg_function">Aggregate Function:</label>
        <select name="agg_function" required>
			<option value="COUNT">COUNT</option>
            <option value="AVG">AVG</option>
            <option value="SUM">SUM</option>
            <option value="MIN">MIN</option>
            <option value="MAX">MAX</option>
        </select><br><br>

        <label for="agg_column">Aggregate Column:</label>
        <select name="agg_column" required>
			<option value="DURATION_IN_DAYS">Duration in Days</option>
            <option value="GUARANTEED_AMOUNT">Guaranteed Amount</option>
			<option value="ATHLETE_ID">Athlete ID</option>
        </select><br><br>

        <label for="count_threshold">Minimum Group Size (Default 1):</label>
        <input type="number" name="count_threshold" value="1" min="1"><br><br>

        <input type="submit" value="Run Nested Aggregation">
    </form>

	<?php
		if (isset($_GET['nestedAggregateRequest'])) {
			handleGETRequest();
		}
	?>

	<hr />

	<h2>Count the Tuples in Contracts</h2>
	<form method="GET" action="contracts.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples"></p>
	</form>

	<hr />

	<h2>Display Tuples in Contracts</h2>
	<form method="GET" action="contracts.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>


	<?php
	// The following code will be parsed as PHP


	function printResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table Contracts:<br>";
		echo "<table>";
		echo "<tr><th>Contract ID</th><th>Status</th><th>Duration in Days</th><th>Guaranteed Amount</th><th>Signing Date</th><th>Athlete ID</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["CONTRACT_ID"] . "</td><td>" . $row["STATUS"] . "</td><td>" . $row["DURATION_IN_DAYS"] . "</td><td>" . $row["GUARANTEED_AMOUNT"] . "</td><td>" . $row["SIGNING_DATE"] . "</td><td>" . $row["ATHLETE_ID"] . "</td></tr>"; //or just use "echo $row[0]"
		}

		echo "</table>";
	}

	function handleUpdateRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['contract_id'],
			":bind2" => $_POST['status']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE Contracts SET status= :bind2 WHERE contract_id=:bind1", $alltuples);
		oci_commit($db_conn);
	}


	// Removes all tuples if table already created, otherwise create table.
	function handleResetRequest()
	{
		global $db_conn;

		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest

		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'CONTRACTS'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM CONTRACTS WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE Contracts (contract_id int PRIMARY KEY, status varchar(200), duration_in_days int, guaranteed_amount decimal, signing_date date, athlete_id int NOT NULL, FOREIGN KEY (athlete_id) REFERENCES Athlete(Id) ON DELETE CASCADE)");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insID'],
			":bind2" => $_POST['insStatus'],
			":bind3" => $_POST['insDuration'],
			":bind4" => $_POST['insAmount'],
			":bind5" => $_POST['insSD'],
			":bind6" => $_POST['insAthleteID'],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into Contracts values (:bind1, :bind2, :bind3, :bind4, TO_DATE(:bind5, 'YYYY-MM-DD'), :bind6)", $alltuples);
		// LEARNED TO USE TO_DATE from https://www.beekeeperstudio.io/blog/how-to-insert-date-in-sql/
		oci_commit($db_conn);
	}

	function handleNestedAggregateRequest()
	{
		global $db_conn;

		$groupAttr = $_GET['group_attribute'];
		$aggFunc = strtoupper($_GET['agg_function']);
		$aggCol = $_GET['agg_column'];
		$countThreshold = intval($_GET['count_threshold']);

		$allowed_group_by = ["STATUS", "DURATION_IN_DAYS", "GUARANTEED_AMOUNT", "ATHLETE_ID"];
		$allowed_funcs = ["COUNT", "AVG", "SUM", "MIN", "MAX"];
		$allowed_cols = ["DURATION_IN_DAYS", "GUARANTEED_AMOUNT", "ATHLETE_ID"];

		if (!in_array($groupAttr, $allowed_group_by) ||
			!in_array($aggFunc, $allowed_funcs) ||
			!in_array($aggCol, $allowed_cols)) {
			echo "<p>Invalid input. Please select valid options.</p>";
			return;
		}

		$query = "SELECT $groupAttr AS GROUP_ATTR, $aggFunc($aggCol) AS AGG_VAL
				FROM Contracts
				GROUP BY $groupAttr
				HAVING $countThreshold <= (
					SELECT COUNT(*)
					FROM Contracts C2
					WHERE Contracts.$groupAttr = C2.$groupAttr)";

			$result = executePlainSQL($query);

			echo "<h3>Query Result:</h3>";
			echo "<table>";
			echo "<tr><th>$groupAttr</th><th>$aggFunc($aggCol)</th></tr>";
			while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
				echo "<tr><td>" . $row["GROUP_ATTR"] . "</td><td>" . $row["AGG_VAL"] . "</td></tr>";
			}
			echo "</table>";
	}	

	function handleAggregateRequest()
	{
		global $db_conn;

		$group_by = $_GET['group_attribute'];
		$agg_func = strtoupper($_GET['agg_function']);
		$agg_column = $_GET['agg_column'];
		$having_function = $_GET['having_function'];
		$having_column = $_GET['having_column'];
		$having_operator = $_GET['having_operator'];
    	$having_value = $_GET['having_value'];
		

		//FOR SECURITY
		$allowed_group_by = ["STATUS", "DURATION_IN_DAYS", "GUARANTEED_AMOUNT", "SIGNING_DATE", "ATHLETE_ID"];
		$allowed_agg_funcs = ["COUNT", "SUM", "AVG", "MIN", "MAX"];
 		$allowed_agg_columns = ["DURATION_IN_DAYS", "GUARANTEED_AMOUNT", "ATHLETE_ID"];
  		$allowed_operators = [">", "<", "=", ">=", "<="];

		if (
			!in_array($group_by, $allowed_group_by) ||
			!in_array($agg_func, $allowed_agg_funcs) ||
			!in_array($agg_column, $allowed_agg_columns)
		) {
			echo "<p>Invalid input. Please select valid options.</p>";
			return;
		}

		$query = "SELECT $group_by AS group_by, $agg_func($agg_column) AS aggregate_val
				  FROM Contracts
				  GROUP BY $group_by";

		if (!empty($having_function) && !empty($having_column) && !empty($having_operator) && !empty($having_value)
			&& in_array($having_operator, $allowed_operators) && in_array($having_function, $allowed_agg_funcs) && in_array($having_column, $allowed_agg_columns)) {
			$query = "SELECT $group_by AS group_by, $agg_func($agg_column) AS aggregate_val, $having_function($having_column) AS having_val 
					FROM Contracts
					GROUP BY $group_by
					HAVING $having_function($having_column) $having_operator $having_value";
		}

		$result = executePlainSQL($query);

		if (!empty($having_function)) {
			echo "<h3>Grouped by $group_by with $agg_func($agg_column) HAVING $having_function($having_column) $having_operator $having_value</h3>";
			echo "<table>";
			echo "<tr><th>$group_by</th><th>$agg_func($agg_column)</th> <th>$having_function($having_column)</th></tr>";

			while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
				echo "<tr><td>" . $row["GROUP_BY"] . "</td><td>" . $row["AGGREGATE_VAL"] . "</td><td>" . $row["HAVING_VAL"] . "</td></tr>";
			}

			echo "</table>";

		} else {
			echo "<h3>Grouped by $group_by with $agg_func($agg_column)</h3>";
			echo "<table>";
			echo "<tr><th>$group_by</th><th>$agg_func($agg_column)</th></tr>";

			while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
				echo "<tr><td>" . $row["GROUP_BY"] . "</td><td>" . $row["AGGREGATE_VAL"] . "</td></tr>";
			}

			echo "</table>";		}
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM Contracts");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in Contracts: " . $row[0] . "<br>";
		}
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM Contracts");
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
			} else if (array_key_exists('nestedAggregateRequest', $_GET)) {
				handleNestedAggregateRequest();
			} else if (array_key_exists('aggregateRequest', $_GET)) {
				handleAggregateRequest();
			} else if (array_key_exists('displayTuples', $_GET)) {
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
