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
	<title>Athlete Table</title>
	<link rel="stylesheet" href="../stylesheet.css">
</head>

<body>
	<h1>Athlete Table</h1>


	<h2>Other Tables</h2>
	<a href="../home.html"> <button>Home Page</button> </a>


	<div class="buttons-container1">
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

    <div class="buttons-container2">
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

    
    <div class="buttons-container3">
        <a href="agents.php">
            <button>Agents</button>
        </a>

        <a href="agencyBranch.php">
            <button>Agency Branch</button>
        </a>
    </div>

    <div class="buttons-container4">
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



	<form method="POST" action="athlete.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Add New Athlete</h2>
	<form method="POST" action="athlete.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Athlete ID: <input type="text" name="insPlayerID" required> <br /><br />
		Full Name: <input type="text" name="insName" required> <br /><br />
		Date of Birth: <input type="date" name="insDOB" required> <br /><br />
		Current Status: 
		<select name="insStatus" required>
			<option value="Active">Active</option>
			<option value="Injured">Injured</option>
			<option value="Retired">Retired</option> <br /><br />
		</select> <br /><br />
		Agent ID: <input type="text" name="insAgentID" required> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit"></p>
	</form>

	<hr />

	<h2>Group Athletes and Apply Aggregate Function</h2>
	<form method="GET" action="athlete.php">
		<input type="hidden" name="aggregateRequest" value="true">

		<label for="group_attribute">Group by:</label>
		<select name="group_attribute" id="group_attribute" required>
			<option value="CURRENT_STATUS">Current Status</option>
			<option value="AGENT_ID">Agent ID</option>
		</select>
		<br><br>

		<label for="agg_function">Aggregate Function:</label>
		<select name="agg_function" id="agg_function" required>
			<option value="COUNT">COUNT</option>
		</select>
		<br><br>

		<label for="agg_column">Column to Aggregate:</label>
		<select name="agg_column" id="agg_column" required>
			<option value="ID">ID</option>
			<option value="AGENT_ID">Agent ID</option>
		</select>
		<br><br>

		<input type="submit" value="Group and Aggregate">
	</form>

	<?php
		if (isset($_GET['aggregateRequest'])) {
			handleGETRequest();
		}
	?>

	<hr />

	<h2>Update Athlete</h2>
	<p>Select an athlete and update its information.</p>

	<form method="POST" action="athlete.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">

		Athlete ID:
		<select name="chosen_id" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT Id FROM Athlete");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["ID"] ."'>". $row["ID"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<br /><br />
		Name: <input type="text" name="name" required> <br /><br />
		Date of Birth: <input type="date" name="dob" required> <br /><br />
		Current Status: 
		<select name="status" required>
			<option value="Active">Active</option>
			<option value="Injured">Injured</option>
			<option value="Retired">Retired</option>
		</select> <br /><br />
		Agent ID: <input type="text" name="agentid" required> <br /><br />

		<input type="submit" value="Update" name="updateSubmit">
	</form>

	<hr />

	<?php
		if (isset($_POST['updateSubmit']) || isset($_POST['insertSubmit'])) {
			handlePOSTRequest();
		}
	?>


	<h2>Display Tuples in Athletes</h2>
	<?php
		if (connectToDB()) {
			global $db_conn;
			$result = executePlainSQL("SELECT * FROM Athlete");
			printResult($result);
			disconnectFromDB();
		}
	?>


	<?php
	// The following code will be parsed as PHP

	function printResult($result)
	{ //prints results from a select statement
		echo "<table>";
		echo "<tr><th>ID</th><th>Full Name</th><th>Date of Birth</th><th>Current Status</th><th>Agent ID</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["ID"] . "</td><td>" . $row["NAME"] . "</td><td>" . $row["DATE_OF_BIRTH"] . "</td><td>" . $row["CURRENT_STATUS"] . "</td><td>" . $row["AGENT_ID"] . "</td></tr>"; //or just use "echo $row[0]"
		}

		echo "</table>";
	}


	function handleUpdateRequest()
	{
		global $db_conn;

		$agentID = array();
		$agentID[":agentID"] = $_POST['agentid'];
		$checkValidID = executeBoundSQL("select count(*) from Agents where agent_id= :agentID", array($agentID));
		$count = oci_fetch_row($checkValidID);
		if ($count[0] == 0) {
			echo "<script>alert('Update failed: Agent ID does not exist!')</script>";
		} else {
			//Getting the values from user and insert data into the table
			$tuple = array(
				":bind1" => $_POST['chosen_id'],
				":bind2" => $_POST['name'],
				":bind3" => $_POST['dob'],
				":bind4" => $_POST['status'],
				":bind5" => $_POST['agentid']
			);

			$alltuples = array(
				$tuple
			);

			executeBoundSQL("UPDATE Athlete SET name= :bind2, date_of_birth = TO_DATE(:bind3, 'YYYY-MM-DD'), current_status = :bind4, agent_id= :bind5 WHERE id=:bind1", $alltuples);
			oci_commit($db_conn);
			echo "<script>alert('Successfully updated!')</script>";
		}
	}

	function handleResetRequest()
	{
		global $db_conn;

		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest

		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'ATHLETE'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM Athlete WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE Athlete (Id int PRIMARY KEY, name varchar(100), date_of_birth date, current_status varchar(100), agent_id int NOT NULL, FOREIGN KEY (agent_id) REFERENCES Agents(agent_id) ON DELETE CASCADE)");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		$agentID = array();
		$agentID[":agentID"] = $_POST['insAgentID'];
		$checkValidID = executeBoundSQL("select count(*) from Agents where agent_id= :agentID", array($agentID));
		$count = oci_fetch_row($checkValidID);

		$athleteID = array();
		$athleteID[":playerID"] = $_POST['insPlayerID'];
		$checkExistID = executeBoundSQL("select count(*) from Athlete where id= :playerID", array($athleteID));
		$exist = oci_fetch_row($checkExistID);

		if ($count[0] == 0) {
			echo "<script>alert('Insert failed: Agent ID does not exist!')</script>";
		} elseif ($exist[0] == 1) {
			echo "<script>alert('Insert failed: Athlete ID already exists!')</script>";
		} else {
			//Getting the values from user and insert data into the table
			$tuple = array(
				":bind1" => $_POST['insPlayerID'],
				":bind2" => $_POST['insName'],
				":bind3" => $_POST['insDOB'],
				":bind4" => $_POST['insStatus'],
				":bind5" => $_POST['insAgentID'],
			);

			$alltuples = array(
				$tuple
			);

			executeBoundSQL("insert into Athlete values (:bind1, :bind2, TO_DATE(:bind3, 'YYYY-MM-DD'), :bind4, :bind5)", $alltuples);
			oci_commit($db_conn);
			echo "<script>alert('Successfully added!')</script>";
		}
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM Athlete");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in Athletes: " . $row[0] . "<br>";
		}
	}

	function handleAggregateRequest()
	{
		global $db_conn;

		$group_by = $_GET['group_attribute'];
		$agg_func = strtoupper($_GET['agg_function']);
		$agg_column = $_GET['agg_column'];

		//FOR SECURITY
		$allowed_group_by = ["CURRENT_STATUS", "AGENT_ID"];
		$allowed_agg_funcs = ["COUNT"];
		$allowed_agg_columns = ["ID", "AGENT_ID"];

		if (
			!in_array($group_by, $allowed_group_by) ||
			!in_array($agg_func, $allowed_agg_funcs) ||
			!in_array($agg_column, $allowed_agg_columns)
		) {
			echo "<p>Invalid input. Please select valid options.</p>";
			return;
		}

		$result = executePlainSQL("SELECT $group_by AS group_by, $agg_func($agg_column) AS aggregate_val
				FROM Athlete
				GROUP BY $group_by");

		echo "<h3>Grouped by $group_by with $agg_func($agg_column)</h3>";
		echo "<table>";
		echo "<tr><th>$group_by</th><th>$agg_func($agg_column)</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["GROUP_BY"] . "</td><td>" . $row["AGGREGATE_VAL"] . "</td></tr>";
		}

		echo "</table>";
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
			} else if (array_key_exists('aggregateRequest', $_GET)) {
				handleAggregateRequest();
			}

			disconnectFromDB();
		}
	}

	if (isset($_POST['reset'])) {
		handlePOSTRequest();
	} else if (
		isset($_GET['countTupleRequest']) ||
		isset($_GET['displayTuplesRequest'])
	) {
		handleGETRequest();
	}
	

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
