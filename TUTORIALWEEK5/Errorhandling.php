<?php
#Include & Require
require 'header.php';
?>
<main>
	<h2>Welcome to PHP Tutorial</h2>
	<hr>
	<p>This is the main content of the PHP tutorial page. Here we learn about includes, files, and error handling.</p>
</main>
<?php
include 'footer.php';

#Error Handling with die
require 'config.php' or die("Required file not found. Contact admin.");



#Try...Catch
try {
    $numerator = 20;
    $denominator = 0;
    if ($denominator == 0) {
        throw new Exception("Division by zero is not allowed.");
    }
    $result = $numerator / $denominator;
    echo "Result: " . $result;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
