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
	<title>AgencyBranch Table</title>
	<link rel="stylesheet" href="../stylesheet.css">
</head>

<body>
	<h1>AgencyBranch Table</h1>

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



	<form method="POST" action="agencyBranch.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<input type="submit" value="Reset" name="reset">
	</form>

	<hr />

	<h2>Insert Values into Agency Branch</h2>
	<form method="POST" action="agencyBranch.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Office Address: <input type="text" name="insAddress" required> <br /><br />
		Agency Name: <input type="text" name="insName" required> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit">
	</form>

	<hr />

	<h2>Delete Agency Branch by Office Address</h2>
	<form method="POST" action="agencyBranch.php">
		<input type="hidden" id="deleteQueryRequest" name="deleteQueryRequest">
		Choose an existing office address:
		<select name="chosen_office_address" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT office_address FROM AgencyBranch");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["OFFICE_ADDRESS"] ."'>". $row["OFFICE_ADDRESS"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<input type="submit" value="Delete" name="deleteSubmit">
	</form>

	<hr />

	<h2>Update Agency Branch</h2>
	<p>Select an office address and provide a new agency name.</p>

	<form method="POST" action="agencyBranch.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">

		Choose an existing office address:
		<select name="chosen_office_address" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT office_address FROM AgencyBranch");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["OFFICE_ADDRESS"] ."'>". $row["OFFICE_ADDRESS"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<br /><br />
		New Agency Name: <input type="text" name="name" required> <br /><br />

		<input type="submit" value="Update" name="updateSubmit">
	</form>

	<hr />

	<h2>Count the Tuples in Agency Branch</h2>
	<form method="GET" action="agencyBranch.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples">
	</form>

	<hr />

	<h2>Filter Table</h2>
	<form method="GET" action="agencyBranch.php">
		<input type="hidden" id="selectionTuplesRequest" name="selectionTuplesRequest">

		Logical operator to combine filters with:
		<select name="logical_operator">
			<option value="OR">OR</option>
			<option value="AND">AND</option>
		</select>
		<br><br>
		<input type="checkbox" name="filter_OA_check">
		Office Address: 
		<select name="OA_operator">
			<option value="=">=</option>
			<option value=">">></option>
			<option value="<"><</option>
			<option value=">=">>=</option>
			<option value="<="><=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_OA"> <br><br>
		
		<input type="checkbox" name="filter_NAME_check">
		Agency Name:
		<select name="NAME_operator">
			<option value="=">=</option>
			<option value=">">></option>
			<option value="<"><</option>
			<option value=">=">>=</option>
			<option value="<="><=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_NAME"> <br><br>

		<input type="submit" name="selectionTuples">
	</form>

	<hr />

	<h2>Display Table</h2>
	<form method="GET" action="agencyBranch.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="checkbox" name="projection_OA" checked> Office Address
		<input type="checkbox" name="projection_Name" checked> Agency Name <br /> <br />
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
			":bind1" => $_POST['chosen_office_address'],
			":bind2" => $_POST['name']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE AgencyBranch SET name= :bind2 WHERE office_address=:bind1", $alltuples);
		oci_commit($db_conn);
	}

	function handleResetRequest()
	{
		global $db_conn;

		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest
		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'AGENCYBRANCH'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM AgencyBranch WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE AgencyBranch (office_address varchar(200) PRIMARY KEY, name varchar(100))");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insName'],
			":bind2" => $_POST['insAddress'],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into AgencyBranch values (:bind2, :bind1)", $alltuples);
		oci_commit($db_conn);
	}

	function handleDeleteRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['chosen_office_address'],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("delete from AgencyBranch where office_address = :bind1", $alltuples);
		oci_commit($db_conn);
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM AgencyBranch");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in AgencyBranch: " . $row[0] . "<br>";
		}
	}

	function handleSelectionRequest()
	{
		global $db_conn;
		$WHEREclause = array();
		$tuple = array();

		$selectedName = isset($_GET["filter_NAME_check"]);
		$selectedOA = isset($_GET["filter_OA_check"]);

		if (!$selectedOA && !$selectedName) {
			echo "<script>alert('Please select at least one attribute!')</script>";
			return; // no checkbox selected at all
		}

		if ($selectedName) {
			if ($_GET["filter_NAME"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["NAME_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}
			$WHEREclause[] = "name" . $_GET["NAME_operator"] . " :bind_name";
			$tuple[":bind_name"] = $_GET['filter_NAME'];
		}

		if ($selectedOA) {
			if ($_GET["filter_OA"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["OA_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}

			$tuple[":bind_oa"] = $_GET['filter_OA'];
			$WHEREclause[] = "office_address" . $_GET["OA_operator"] . " :bind_oa";
		}

		$alltuples = array(
			$tuple
		);

		

		$SQL = implode(" " . $_GET["logical_operator"] ." ", $WHEREclause);
		$result = executeBoundSQL("SELECT * FROM AgencyBranch WHERE " . $SQL, $alltuples);
		printResult($result);
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$attributes_selected = array();
		if (isset($_GET["projection_OA"])) {
			$attributes_selected[] = "OFFICE_ADDRESS";
		}
		if (isset($_GET["projection_Name"])) {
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
		$result = executePlainSQL("SELECT $attributeList FROM AgencyBranch");


		echo "<br>Retrieved data from table AgencyBranch:<br>";
		echo "<table>";
		echo "<tr>";
		foreach ($attributes_selected as $a) {
			echo "<th>" . $a . "</th>";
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

	function printResult($result)
	{ 
		$attributes = array("OFFICE_ADDRESS", "NAME");
		echo "<br>Retrieved data from table AgencyBranch:<br>";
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

	if (isset($_POST['reset']) || isset($_POST['updateSubmit']) || isset($_POST['insertSubmit']) || isset($_POST['deleteSubmit'])) {
		handlePOSTRequest();
	} else if (isset($_GET['countTupleRequest']) || isset($_GET['displayTuplesRequest']) || isset($_GET['selectionTuplesRequest'])) {
		handleGETRequest();
	}

	// End PHP parsing and send the rest of the HTML content
	?>

</body>

</html>
