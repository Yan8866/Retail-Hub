<?php
require 'includes/database.php';
require 'includes/auth.php';

session_start();

if (!isLoggedIn()) {
    die("Unauthorized");
}

$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];
?>

<html>
	<title>GTOnline View Friends</title>
    <head>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	</head>
	
	<body>
        <div id="main_container">
		    <!-- <?php include("lib/menu.php"); ?> -->
            
			<div class="center_content">
				<div class="center_left">
					<!-- <div class="title_name"><?php print $user_name; ?></div>           -->
					
					<div class="features">   	
						<div class="profile_section p-5">
							<table class="table">
                                <thead>
                                    <tr>
                                        <th class="heading">Manufacturer Name</th>
                                        <th class="heading">Number of Products</th>
                                        <th class="heading">Drilldown</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php								
                                        $sql = "SELECT Manufacturer, COUNT(DISTINCT PID) AS NumOfProducts, \n"
                                        . "AVG(RetailPrice) AS AvgPrice, \n"
                                        . "MIN(RetailPrice) AS MinPrice, \n"
                                        . "MAX(RetailPrice) AS MaxPrice\n"
                                        . "FROM product\n"
                                        . "GROUP BY Manufacturer\n"
                                        . "ORDER BY  AvgPrice  DESC\n"
                                        . "LIMIT 100;";
                                                
                                        $result = mysqli_query($conn, $sql);
                                        if (!empty($result) && (mysqli_num_rows($result) == 0) ) {
                                            array_push($error_msg,  "SELECT ERROR: <br>" . __FILE__ ." line:". __LINE__ );
                                        }
                                        if ($result === false) {
                                            echo mysqli_error($conn);
                                            return;
                                        }
                                        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                                            print "<tr>";
                                            print "<td>{$row['Manufacturer']}</td>";
                                            print "<td>{$row['NumOfProducts']}</td>";
                                            print "</tr>";							
                                        }									
                                    ?>
                                </tbody>
							</table>						
						</div>	
					 </div> 
				</div> 
            
                    
				<div class="clear"></div> 
			</div>    
		 
		</div>
	</body>
</html>