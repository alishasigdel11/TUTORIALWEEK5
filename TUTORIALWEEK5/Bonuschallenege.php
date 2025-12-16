<?php
$name = " John Doe ";
$email = "johndoe@gmail.com";
$message = " Hello there! ";

$sanitized_name = htmlspecialchars(trim($name), ENT_QUOTES, 'UTF-8');
$sanitized_email = htmlspecialchars(trim($email), ENT_QUOTES, 'UTF-8');
$sanitized_message = htmlspecialchars(trim($message), ENT_QUOTES, 'UTF-8');

$timestamp = date("Y-m-d H:i:s");
$contact_entry = "$timestamp, $sanitized_name, $sanitized_email, $sanitized_message\n";

$file = fopen("contacts.csv", "a");
if ($file) {
    fwrite($file, $contact_entry);
    fclose($file);
    echo "Contact saved successfully.<br>";
} else {
    echo "Failed to open contacts file.<br>";
}
$file = fopen("contacts.csv", "r");
if ($file) {
    echo "<h2>Contact List</h2>";
    echo "<table border='1'>
            <tr>
                <th>Timestamp</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
            </tr>";
    while (!feof($file)) {
        $line = fgets($file);
        if ($line !== false && trim($line) != "") {
            list($time, $name, $email, $message) = explode(", ", $line);
            echo "<tr>
                    <td>$time</td>
                    <td>$name</td>
                    <td>$email</td>
                    <td>$message</td>
                  </tr>";
        }
    }
    echo "</table>";
    fclose($file);
} else {
    echo "Failed to read contacts file.";
}
?>
