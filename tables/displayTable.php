<?php
// The preceding tag tells the web server to parse the following text as PHP
// rather than HTML (the default)

// The following 3 lines allow PHP errors to be displayed along with the page
// content. Delete or comment out this block when it's no longer needed.
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

require_once("../dbConnect.php");
$attributeNames = array();
if (isset($_POST['reset'])) {
    handlePOSTRequest();
} else if (isset($_GET['pickRelationRequest'])) {
    handleGETRequest();
}
?>

<html>

<head>
	<title>Display Table</title>
	<link rel="stylesheet" href="../stylesheet.css">
</head>

<body>
	<h1>Display Table</h1>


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

	<hr />

    <h2>Display Table</h2>
	<p>Select a relation to display its tuples.</p>

	<form method="GET" action="displayTable.php">
		<input type="hidden" id="pickRelationRequest" name="pickRelationRequest">

		Relation:
		<select name="tableName" required>
			<?php
				// Reference: https://stackoverflow.com/questions/43753387/how-to-make-html-dropdown-list-with-values-from-database
				// Adapted code to make HTML dropdown with values from the oracle database
				if (connectToDB()) {
					global $db_conn;
                    // Reference: https://stackoverflow.com/questions/3913620/get-all-table-names-of-a-particular-database-by-sql-query
                    // SQL query to obtain all table names in the database
					$result = executePlainSQL("SELECT table_name FROM user_tables");
					while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                        $tableName = $row["TABLE_NAME"];
						echo "<option value='$tableName'>$tableName</option>";
					}
					disconnectFromDB();
				}
			?>
		</select> 
		<input type="submit" value="pick" name="pickRelation">
	</form>


    
    <?php if (!empty($attributeNames)) { ?>
        <form method="GET" action="displayTable.php">
            <input type="hidden" id="displayTuplesRequest" name="displayTuplesRequest">
            <?php
                // Reference: https://stackoverflow.com/questions/6547209/passing-an-array-using-an-html-form-hidden-element
                // Adapted code to use multiple hidden input to pass an array via GET
                $TableName = $_GET["tableName"];
                echo "Please select the attributes you wish to see for $TableName <br>";
                echo "<input type='hidden' name='tableName' value='$TableName'>";
                foreach ($attributeNames as $a) {
                    echo "<input type='hidden' name='attributeNames[]' value=$a>";
                    echo "<input type='checkbox' name='$a' checked> $a";
                }
            ?>
            <br>
            <input type="submit" name="displayTuples">
        </form>
    <?php } ?>




	<?php
	// The following code will be parsed as PHP

    function handleDisplayRequest() {
        global $db_conn;
        global $attributeNames;
        $attributes_selected = array();
        $numAttributes_selected = 0;
        foreach ($_GET['attributeNames'] as $a) {
            if (isset($_GET[$a])) {
                $attributes_selected[] = $a;
                $numAttributes_selected++;
            };
        }

        if ($numAttributes_selected == 0) {
            echo "<script>alert('Choose at least one attribute!')</script>";
			return;
        }

        $attributeList = implode(",", $attributes_selected);
        $result = executePlainSQL("SELECT $attributeList FROM " . $_GET['tableName']);
        printResult($result, $attributes_selected);
    }
	function printResult($result, $attributes)
	{ 
		echo "<br>Retrieved data from table " . $_GET['tableName'] . ":<br><br>";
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

	function handleRelationRequest()
	{
        // Reference: https://stackoverflow.com/questions/8739203/oracle-query-to-fetch-column-names
        // To retrieve a list of attribute names for a specific relation
		global $db_conn;
        global $attributeNames;
        $tableName = $_GET["tableName"];
		$result = executePlainSQL("SELECT COLUMN_NAME from USER_TAB_COLUMNS WHERE TABLE_NAME =  '$tableName'");
        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
            $attributeNames[] = $row["COLUMN_NAME"];
        }
	}

	// HANDLE ALL POST ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handlePOSTRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('updateQueryRequest', $_POST)) {
				handleUpdateRequest();
			} 
			disconnectFromDB();
		}
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('pickRelation', $_GET)) {
				handleRelationRequest();
			} elseif (array_key_exists('displayTuples', $_GET)) {
				handleDisplayRequest();
			}

			disconnectFromDB();
		}
	}

    if (isset($_GET['displayTuplesRequest'])) {
        handleGETRequest();
    }
	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
