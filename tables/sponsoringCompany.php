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
	<title>SponsoringCompany Table</title>
	<link rel="stylesheet" href="../stylesheet.css">
</head>

<body>
	<h1>SponsoringCompany Table</h1>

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



	<form method="POST" action="sponsoringCompany.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<input type="submit" value="Reset" name="reset">
	</form>

	<hr />

	<h2>Insert Sponsor Company</h2>
	<form method="POST" action="sponsoringCompany.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Name: <input type="text" name="insname" required> <br /><br />
		Industry: <input type="text" name="insindustry" required> <br /><br />
		Headquarter City: <input type="text" name="inshq" required> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit">
	</form>

	<hr />

	<h2>Delete Sponsor Company by Name & Industry</h2>
	<form method="POST" action="sponsoringCompany.php">
		<input type="hidden" id="deleteQueryRequest" name="deleteQueryRequest">
		Name:
		<select name="chosen_name" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT name FROM SponsoringCompany");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["NAME"] ."'>". $row["NAME"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<br><br>
		Industry:
		<select name="chosen_industry" required>
			<?php
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT industry FROM SponsoringCompany");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["INDUSTRY"] ."'>". $row["INDUSTRY"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<br><br>
		<input type="submit" value="Delete" name="deleteSubmit">
	</form>

	<hr />

	<h2>Update Sponsor Company</h2>
	<p>Select an Sponsor Company and update its information.</p>

	<form method="POST" action="sponsoringCompany.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">

		Name:
		<select name="chosen_name" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT name FROM SponsoringCompany");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["NAME"] ."'>". $row["NAME"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<br /><br />

		Industry:
		<select name="chosen_industry" required>
			<?php
				if (connectToDB()) {
					global $db_conn;
					$result = executePlainSQL("SELECT industry FROM SponsoringCompany");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
						echo "<option value='" . $row["INDUSTRY"] ."'>". $row["INDUSTRY"] ."</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<br /><br />
		Headquarter City: <input type="text" name="hq" required> <br /><br />

		<input type="submit" value="Update" name="updateSubmit">
	</form>

	<hr />

	<h2>Count the Tuples in SponsoringCompany</h2>
	<form method="GET" action="sponsoringCompany.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples">
	</form>

	<hr />

	<h2>Filter Table</h2>
	<form method="GET" action="sponsoringCompany.php">
		<input type="hidden" id="selectionTuplesRequest" name="selectionTuplesRequest">

		<input type="checkbox" name="filter_industry_check">
		Industry:
		<select name="industry_operator">
			<option value="=">=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_industry"> <br><br>
		
		<input type="checkbox" name="filter_name_check">
		Name:
		<select name="name_operator">
			<option value="=">=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_name"> <br><br>

		<input type="checkbox" name="filter_hq_check">
		Headquarter City:
		<select name="hq_operator">
			<option value="=">=</option>
			<option value="!=">Not equal to</option>
		</select>
		<input type="text" name="filter_hq"> <br><br>

		<input type="submit" name="selectionTuples">
	</form>

	<hr />

	<h2>Display Table</h2>
	<form method="GET" action="sponsoringCompany.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="checkbox" name="projection_industry" checked> Industry
		<input type="checkbox" name="projection_name" checked> Name
		<input type="checkbox" name="projection_hq" checked> Headquarter City <br><br>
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
			":bind1" => $_POST['chosen_name'],
			":bind2" => $_POST['chosen_industry'],
			":bind3" => $_POST["hq"],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE SponsoringCompany SET hq_city= :bind3 WHERE industry= :bind2 AND name= :bind1", $alltuples);
		oci_commit($db_conn);
	}

	function handleResetRequest()
	{
		global $db_conn;

		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest
		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'SponsoringCompany'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM SponsoringCompany WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE SponsoringCompany (industry varchar(100), name varchar(100), hq_city varchar(100), PRIMARY KEY (industry, name))");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insindustry'],
			":bind2" => $_POST['insname'],
			":bind3" => $_POST['inshq']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into SponsoringCompany values (:bind1, :bind2, :bind3)", $alltuples);
		oci_commit($db_conn);
	}

	function handleDeleteRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['chosen_industry'],
			":bind2" => $_POST['chosen_name'],
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("delete from SponsoringCompany where industry = :bind1 AND name = :bind2", $alltuples);
		oci_commit($db_conn);
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM SponsoringCompany");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in SponsoringCompany: " . $row[0] . "<br>";
		}
	}

	function handleSelectionRequest()
	{
		global $db_conn;
		$WHEREclause = array();
		$tuple = array();
		
		$selectedINDUSTRY = isset($_GET["filter_industry_check"]);
		$selectedNAME = isset($_GET["filter_name_check"]);
		$selectedHQ = isset($_GET["filter_hq_check"]);

		if ((!$selectedINDUSTRY && !$selectedNAME) && !$selectedHQ) {
			echo "<script>alert('Please select at least one attribute!')</script>";
			return; // no checkbox selected at all
		}

		if ($selectedNAME) {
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

		if ($selectedINDUSTRY) {
			if ($_GET["filter_industry"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["industry_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}

			$tuple[":bind_industry"] = $_GET['filter_industry'];
			$WHEREclause[] = "industry" . $_GET["industry_operator"] . " :bind_industry";
		}

		if ($selectedHQ) {
			if ($_GET["filter_hq"] == NULL) {
				echo "<script>alert('Please enter a value for all checked attributes!')</script>";
				return;	
			}
			if ($_GET["hq_operator"] == NULL) {
				echo "<script>alert('Please enter an comparison operator for all checked attributes!')</script>";
				return;	
			}

			$tuple[":bind_hq"] = $_GET['filter_hq'];
			$WHEREclause[] = "hq_city" . $_GET["hq_operator"] . " :bind_hq";
		}

		$alltuples = array(
			$tuple
		);

		$SQL = implode(" AND ", $WHEREclause);
		$result = executeBoundSQL("SELECT * FROM SponsoringCompany WHERE " . $SQL, $alltuples);
		printResult($result);
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$attributes_selected = array();
		if (isset($_GET["projection_industry"])) {
			$attributes_selected[] = "INDUSTRY";
		}
		if (isset($_GET["projection_name"])) {
			$attributes_selected[] = "NAME";
		}
		if (isset($_GET["projection_hq"])) {
			$attributes_selected[] = "HQ_CITY";
		}

		if (count($attributes_selected) == 0) {
			// Reference: https://stackoverflow.com/questions/46305353/creating-a-popup-message-after-clicking-submit-button
			// Learned about using js' alert() to have pop ups
			echo "<script>alert('Choose at least one attribute!')</script>";
			return;
		}

		// Idea to use implode from https://stackoverflow.com/questions/11630666/php-mysql-custom-column-display-via-checkbox-select
		$attributeList = implode(",", $attributes_selected);
		$result = executePlainSQL("SELECT $attributeList FROM SponsoringCompany");


		echo "<br>Retrieved data from table SponsoringCompany:<br>";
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

	function printResult($result)
	{ 
		$attributes = array("INDUSTRY", "NAME", "HQ_CITY");
		echo "<br>Retrieved data from table SponsoringCompany:<br>";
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
