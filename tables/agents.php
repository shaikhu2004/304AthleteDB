<?php
// The following 3 lines allow PHP errors to be displayed along with the page
// content. Delete or comment out this block when it's no longer needed.
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// TODO COMMENT OUT ^

require_once("../dbConnect.php");
?>

<html>

<head>
	<title>Agents Table</title>
	<link rel="stylesheet" href="../stylesheet.css">
</head>

<body>
	<h1>Agents Table</h1>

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



	<form method="POST" action="agents.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<input type="submit" value="Reset" name="reset">
	</form>

	<hr />

	<h2>Insert Agent</h2>
	<form method="POST" action="agents.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Agent ID: <input type="number" name="insid" required> <br /><br />
		Name: <input type="text" name="insname" required> <br /><br />
		Date of Birth: <input type="date" name="insdob" required> <br /><br />
		Office Address: <input type="text" name="insoa" required> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit">
	</form>

	<hr />

	<?php
		if (isset($_POST['reset']) || isset($_POST['updateSubmit']) || isset($_POST['insertSubmit']) || isset($_POST['deleteSubmit'])) {
			handlePOSTRequest();
		}
	?>

	<h2>Delete Agent</h2>
	<form method="POST" action="agents.php">
		<input type="hidden" id="deleteQueryRequest" name="deleteQueryRequest">
		Choose an agent to remove:
		<select name="chosen_id" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT agent_id, name, office_address FROM Agents");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						$agentID = $row["AGENT_ID"];
						$name = $row["NAME"];
						$oa = $row["OFFICE_ADDRESS"];
						echo "<option value='$agentID'> ID: $agentID || Name: $name || Office Address: $oa </option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<input type="submit" value="Delete" name="deleteSubmit">
	</form>

	<hr />

	<h2>Update Agent</h2>
	<p>Select an agent and update its information.</p>

	<form method="POST" action="agents.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">

		Agent ID:
		<select name="chosen_id" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT agent_id FROM Agents");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["AGENT_ID"] ."'>". $row["AGENT_ID"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<br /><br />
		Name: <input type="text" name="name" required> <br /><br />
		Date of Birth: <input type="date" name="dob" required> <br /><br />
		Office Address: <input type="text" name="oa" required> <br /><br />

		<input type="submit" value="Update" name="updateSubmit">
	</form>

	<hr />

	<h2>Count the Tuples in Agents</h2>
	<form method="GET" action="agents.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples">
	</form>

	<hr />

	<h2>Find Athletes Managed</h2>
	<form method="POST" action="agents.php">
		<input type="hidden" id="joinQueryRequest" name="joinQueryRequest">
		Agent ID:
		<input type="text" name="joinID"> <br><br>
		<input type="submit" value="Find" name="joinSubmit">
	</form>

	<?php
		if (isset($_POST['joinSubmit'])) {
			handlePOSTRequest();
		}
	?>

	<hr />

	<h2>Filter Table</h2>
	<form method="GET" action="agents.php">
		<input type="hidden" id="selectionTuplesRequest" name="selectionTuplesRequest">

		Logical operator to combine filters with:
		<select name="logical_operator">
			<option value="OR">OR</option>
			<option value="AND">AND</option>
		</select>
		<br><br>
		<input type="checkbox" name="filter_id_check">
		Agent ID:
		<select name="id_operator">
			<option value="=">=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_id"> <br><br>

		<input type="checkbox" name="filter_dob_check">
		Date of Birth: 
		<select name="dob_operator">
			<option value="=">=</option>
			<option value=">">></option>
			<option value="<"><</option>
			<option value=">=">>=</option>
			<option value="<="><=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="date" name="filter_dob"> <br><br>
		
		<input type="checkbox" name="filter_name_check">
		Name:
		<select name="name_operator">
			<option value="=">=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_name"> <br><br>

		<input type="checkbox" name="filter_oa_check">
		Office Address:
		<select name="oa_operator">
			<option value="=">=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_oa"> <br><br>

		<input type="submit" name="selectionTuples">
	</form>

	<?php
		if (isset($_GET['selectionTuplesRequest'])) {
			handleGETRequest();
		}
	?>

	<hr />

	<h2>Display Table</h2>
	<form method="GET" action="agents.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="checkbox" name="projection_id" checked> Agent ID
		<input type="checkbox" name="projection_dob" checked> Date of Birth
		<input type="checkbox" name="projection_name" checked> Name
		<input type="checkbox" name="projection_oa" checked> Office Address <br /> <br />
		<input type="submit" name="displayTuples">
	</form>

	<?php
	// The following code will be parsed as PHP
	// TODO Remove current table from "Other table" list


	function handleUpdateRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['chosen_id'],
			":bind2" => $_POST['name'],
			":bind3" => $_POST["dob"],
			":bind4" => $_POST["oa"],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE Agents SET name= :bind2, date_of_birth = TO_DATE(:bind3, 'YYYY-MM-DD'), office_address= :bind4 WHERE agent_id=:bind1", $alltuples);
		oci_commit($db_conn);
	}

	function handleResetRequest()
	{
		global $db_conn;

		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest
		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'AGENTS'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM Agents WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE Agents (agent_id int PRIMARY KEY, name varchar(100), date_of_birth date, office_address varchar(200), FOREIGN KEY (office_address) REFERENCES AgencyBranch)");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insid'],
			":bind2" => $_POST['insname'],
			":bind3" => $_POST['insdob'],
			":bind4" => $_POST['insoa']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into Agents values (:bind1, :bind2, TO_DATE(:bind3, 'YYYY-MM-DD'), :bind4)", $alltuples);
		oci_commit($db_conn);
	}

	function handleJoinRequest()
	{
		global $db_conn;

		$agentID = array();
		$agentID[":agentID"] = $_POST['joinID'];
		$checkValidID = executeBoundSQL("select count(*) from Agents where agent_id= :agentID", array($agentID));
		$count = oci_fetch_row($checkValidID);
		
		if ($count[0] == 0) {
			echo "<script>alert('Failure: Agent ID does not exist!')</script>";
		} else {
			//Getting the values from user and insert data into the table

			$result = executeBoundSQL('select ag.agent_id AS "Agent ID", ag.name AS "Agent Name", ag.office_address AS "Office Address", a.id AS "Athlete ID", a.name AS "Athlete Name" from Agents ag, Athlete a WHERE ag.agent_id = :agentID AND a.agent_id = :agentID', array($agentID));
			$attributes = array("Agent ID", "Agent Name", "Office Address", "Athlete ID", "Athlete Name");
			printResult($result, $attributes);
		}
	}

	function handleDeleteRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['chosen_id'],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("delete from Agents where agent_id = :bind1", $alltuples);
		oci_commit($db_conn);
		echo "<script>alert('Successfully removed!')</script>";
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM Agents");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in Agents: " . $row[0] . "<br>";
		}
	}

	function handleSelectionRequest()
	{
		global $db_conn;
		$WHEREclause = array();
		$tuple = array();
		
		$selectedID = isset($_GET["filter_id_check"]);
		$selectedDOB = isset($_GET["filter_dob_check"]);
		$selectedName = isset($_GET["filter_name_check"]);
		$selectedOA = isset($_GET["filter_oa_check"]);

		if ((!$selectedID && !$selectedDOB) && (!$selectedName && !$selectedOA)) {
			echo "<script>alert('Please select at least one attribute!')</script>";
			return; // no checkbox selected at all
		}

		if ($selectedName) {
			if ($_GET["filter_name"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["name_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}
			$WHEREclause[] = "name" . $_GET["name_operator"] . " :bind_name";
			$tuple[":bind_name"] = $_GET['filter_name'];
		}

		if ($selectedOA) {
			if ($_GET["filter_oa"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["oa_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}

			$tuple[":bind_oa"] = $_GET['filter_oa'];
			$WHEREclause[] = "office_address" . $_GET["oa_operator"] . " :bind_oa";
		}

		if ($selectedID) {
			if ($_GET["filter_id"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["id_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}

			$tuple[":bind_id"] = $_GET['filter_id'];
			$WHEREclause[] = "agent_id" . $_GET["id_operator"] . " :bind_id";
		}

		if ($selectedDOB) {
			if ($_GET["filter_dob"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["dob_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}

			$tuple[":bind_dob"] = $_GET['filter_dob'];
			$WHEREclause[] = "date_of_birth" . $_GET["dob_operator"] . " TO_DATE(:bind_dob, 'YYYY-MM-DD')";
		}

		$alltuples = array(
			$tuple
		);

		$SQL = implode(" " . $_GET["logical_operator"] ." ", $WHEREclause);
		$result = executeBoundSQL("SELECT * FROM Agents WHERE " . $SQL, $alltuples);
		$attributes = array("AGENT_ID", "NAME", "DATE_OF_BIRTH", "OFFICE_ADDRESS");
		printResult($result, $attributes);
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$attributes_selected = array();
		if (isset($_GET["projection_id"])) {
			$attributes_selected[] = "AGENT_ID";
		}
		if (isset($_GET["projection_dob"])) {
			$attributes_selected[] = "DATE_OF_BIRTH";
		}
		if (isset($_GET["projection_oa"])) {
			$attributes_selected[] = "OFFICE_ADDRESS";
		}
		if (isset($_GET["projection_name"])) {
			$attributes_selected[] = "NAME";
		}

		if (count($attributes_selected) == 0) {
			// Reference: https://stackoverflow.com/questions/46305353/creating-a-popup-message-after-clicking-submit-button
			// Learned about using js' alert() to have pop ups
			echo "<script>alert('Choose at least one attribute!')</script>";
			return;
		}

		// Idea to use implode from https://stackoverflow.com/questions/11630666/php-mysql-custom-column-display-via-checkbox-select
		$attributeList = implode(",", $attributes_selected);
		$result = executePlainSQL("SELECT $attributeList FROM Agents");


		echo "<br>Retrieved data from table Agents:<br>";
		echo "<table>";
		echo "<tr>";
		foreach ($attributes_selected as $a) {
			echo "<th> " . $a . " </th>";
		}
		echo "</tr>";


		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr>";
			foreach ($attributes_selected as $a) {
				echo "<td>";
				echo $row[$a];
				echo "</td>";
			}
			echo "</tr>";
		}

		echo "</table>";
	}

	function printResult($result, $attributes)
	{ 
		echo "<table>";
		echo "<tr>";
		foreach ($attributes as $a) {
			echo "<th>" . $a . "</th>";
		}
		echo "</tr>";


		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr>";
			foreach ($attributes as $a) {
				echo "<td>";
				echo $row[$a];
				echo "</td>";
			}
			echo "</tr>";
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
			} else if (array_key_exists('deleteQueryRequest', $_POST)) {
				handleDeleteRequest();
			} else if (array_key_exists('joinQueryRequest', $_POST)) {
				handleJoinRequest();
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
			} elseif (array_key_exists('selectionTuples', $_GET)) {
				handleSelectionRequest();
			}

			disconnectFromDB();
		}
	}

	if (isset($_GET['countTupleRequest']) || isset($_GET['displayTuplesRequest'])) {
		handleGETRequest();
	}

	// End PHP parsing and send the rest of the HTML content
	?>

</body>

</html>
