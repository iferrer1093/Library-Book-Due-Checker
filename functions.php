<!-- This functions.php page is from Isaac Ferrer -->
<?php
function checkBookStatus($returnDate, $dueDate) {

    $return = date_create($returnDate);
    $due = date_create($dueDate);
    // This chunk creates the variables I need.
    
    $diff = date_diff($return, $due);
    // This chunk gets the difference

    $returnTime = strtotime($returnDate);
    $dueTime = strtotime($dueDate);
    // This chunk compares the timestamps between the $returntime and $duetime variables

    if ($returnTime > $dueTime) {
        return "The book is overdue by {$diff->y} years, {$diff->m} months, and {$diff->d} days.";
    } elseif ($returnTime < $dueTime) {
        return "The book is due in {$diff->y} years, {$diff->m} months, and {$diff->d} days.";
    } else {
        return "The book is due today.";
    }
}
    // This if statement tells the user if their book is overdue, and when their book is due.  
?>
