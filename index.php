<!-- This index.php page is from Isaac Ferrer -->

<?php
include "functions.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Due Date Checker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Library Book Checker</h1>

    <?php
    if (isset($_GET["return_date"]) && isset($_GET["due_date"])) {
        $returnDate = $_GET["return_date"];
        $dueDate = $_GET["due_date"];
        // This chunk uses $_GET to check if the form has been filled in yet and sets the variables in this page to the due dates and return dates from the form.php page.

        echo "<p>Return Date Entered: " . ($returnDate) . "</p>";
        echo "<p>Due Date Entered: " . ($dueDate) . "</p>";
        // This chunk just echos out the return date and due date.

        echo "<h2>" . checkBookStatus($returnDate, $dueDate) . "</h2>";
        // This echo statement just returns the book status.
    }   

    
    include "form.php";
    // This chunk ensures that the form is always shown
    ?>
</body>
</html>
