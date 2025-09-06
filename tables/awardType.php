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
	<title>AwardType Table</title>
	<link rel="stylesheet" href="../stylesheet.css">
</head>

<body>
	<h1>AwardType Table</h1>

	<h2>Other Tables</h2>
	<a href="home.php"> <button>Home Page</button> </a>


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



	<form method="POST" action="awardType.php">
		<!-- "action" specifies the file or page that will receive the form data for processing. As with this example, it can be this same file. -->
		<input type="hidden" id="resetTablesRequest" name="resetTablesRequest">
		<p><input type="submit" value="Reset" name="reset"></p>
	</form>

	<hr />

	<h2>Insert Values into AwardType</h2>
	<form method="POST" action="awardType.php">
		<input type="hidden" id="insertQueryRequest" name="insertQueryRequest">
		Name: <input type="text" name="insName"> <br /><br />
		Award Category: <input type="text" name="insCategory"> <br /><br />

		<input type="submit" value="Insert" name="insertSubmit"></p>
	</form>

	<hr />

	<h2>Update Award Category in AwardType</h2>
	<p>The values are case sensitive and if you enter in the wrong case, the update statement will not do anything.</p>

	<form method="POST" action="awardType.php">
		<input type="hidden" id="updateQueryRequest" name="updateQueryRequest">
		Name: <input type="text" name="name"> <br /><br />
		New Award Category: <input type="text" name="award_category"> <br /><br />

		<input type="submit" value="Update" name="updateSubmit"></p>
	</form>

	<hr />

	<h2>Count the Tuples in AwardType</h2>
	<form method="GET" action="awardType.php">
		<input type="hidden" id="countTupleRequest" name="countTupleRequest">
		<input type="submit" name="countTuples"></p>
	</form>

	<hr />

	<h2>Display Tuples in AwardType</h2>
	<form method="GET" action="awardType.php">
		<input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
		<input type="submit" name="displayTuples"></p>
	</form>

	<hr />

	<h2>Find Athletes who have won <strong>All</strong> Awards in a Category</h2>
	<form method="GET" action="awardType.php">
		<input type="hidden" id="divisionQueryRequest" name="divisionQueryRequest">
		Choose an Award Category:
		<select name="chosen_category" required>
			<?php

				if (connectToDB()) {
					global $db_conn;
					$categories = executePlainSQL("SELECT DISTINCT Award_category FROM AwardType");
					while ($row = OCI_Fetch_Array($categories, OCI_ASSOC)) {
						$awardCategory = $row["AWARD_CATEGORY"];
						echo "<option value='$awardCategory'>$awardCategory</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<input type="submit" value="Find" name="division">
	</form>

	<?php
		if (isset($_GET['divisionQueryRequest'])) {
			handleGETRequest();
		}
	?>



	<?php
	// The following code will be parsed as PHP

	function handleDivision()
	
	{
    global $db_conn;

    $category = $_GET['chosen_category'];

    $query = "
        SELECT a.Id, a.Name
		FROM Athlete a
		WHERE NOT EXISTS (
    		(SELECT at.Name
     		FROM AwardType at
     		WHERE at.Award_category = '$category')

    		MINUS

			(SELECT w.Award_name
			FROM Wins w, AwardType at 
			WHERE w.Award_name = at.Name AND 
   			w.Athlete_id = a.Id AND at.Award_category = '$category')
			)

    ";

    $result = executePlainSQL($query);

    echo "Athletes who have won all awards in category: <strong>$category</strong>";
    echo "<table>";
    echo "<tr><th>Athlete Id</th><th>Name</th></tr>";

    while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
        echo "<tr><td>" . $row["ID"] . "</td><td>" . $row["NAME"] . "</td></tr>";
    }

    echo "</table>";
}


	function printResult($result)
	{ //prints results from a select statement
		echo "<br>Retrieved data from table AwardType:<br>";
		echo "<table>";
		echo "<tr><th>Name</th><th>Award Category</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["NAME"] . "</td><td>" . $row["AWARD_CATEGORY"] . "</td></tr>"; //or just use "echo $row[0]"
		}

		echo "</table>";
	}

	function handleUpdateRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['name'],
			":bind2" => $_POST['award_category']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("UPDATE AwardType SET award_category= :bind2 WHERE name=:bind1", $alltuples);
		oci_commit($db_conn);
	}

	function handleResetRequest()
	{
		global $db_conn;
		
		// How to check if a table already exists from https://stackoverflow.com/questions/64066561/oracle-if-exists-in-a-oracle-database
		// Idea from handleCountRequest
		$validTable = executePlainSQL("select count(*) from USER_TABLES where TABLE_NAME = 'AWARDTYPE'");
		$row = oci_fetch_row($validTable);

		if ($row[0]) {
			executePlainSQL("DELETE FROM AwardType WHERE 1=1");
		} else {
			echo "<br> creating new table <br>";
			executePlainSQL("CREATE TABLE AwardType (name varchar(100) PRIMARY KEY, award_category varchar(200))");
		}
		oci_commit($db_conn);
	}

	function handleInsertRequest()
	{
		global $db_conn;

		//Getting the values from user and insert data into the table
		$tuple = array(
			":bind1" => $_POST['insName'],
			":bind2" => $_POST['insCategory']
		);

		$alltuples = array(
			$tuple
		);

		executeBoundSQL("insert into AwardType values (:bind1, :bind2)", $alltuples);
		oci_commit($db_conn);
	}

	function handleCountRequest()
	{
		global $db_conn;

		$result = executePlainSQL("SELECT Count(*) FROM AwardType");

		if (($row = oci_fetch_row($result)) != false) {
			echo "<br> The number of tuples in AwardType: " . $row[0] . "<br>";
		}
	}

	function handleDisplayRequest()
	{
		global $db_conn;
		$result = executePlainSQL("SELECT * FROM AwardType");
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
			} else if (array_key_exists('division', $_GET)) {
				handleDivision();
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
