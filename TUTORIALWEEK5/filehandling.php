<?php
#Create and Write to a File
$file = fopen("note.txt", "w");
if ($file) {
    fwrite($file, "Hi, my name Alisha Sigdel.\n");
    fwrite($file, "I study at Biratnagar International College.\n");
    fclose($file);

    echo "File 'note.txt' created and written successfully.";
} else {
    echo "Failed to create the file.";
}

# Read from a File
//Openning note.txt in read mode
$file = fopen("note.txt", "r");
if ($file) {
    $content = fread($file, filesize("note.txt"));
    //showing the content
    echo "File Content:<br>";
    echo nl2br($content); 
    fclose($file);
} else {
    echo "Failed to open the file.";
}

# Read Line by Line
//Reopening note.txt in read mode
$file = fopen("note.txt", "r");
if ($file) {
    echo "Reading file line by line:<br>";
    //Using a while loop with fgets() and feof()
    while (!feof($file)) {
        $line = fgets($file); 
        if ($line !== false) {
            echo nl2br($line);
        }
    }
    fclose($file);
} else {
    echo "Failed to open the file.";
}

# Append to a File
//Open note.txt in append mode
$file = fopen("note.txt", "a");
if ($file) {
    // Add a new line
    fwrite($file, "Appended via php tutorial week 5.\n");
    //Close the file
    fclose($file);

    //Reopening in read mode to show updated content
    $file = fopen("note.txt", "r");
    echo "Updated File Content:<br>";
    while (!feof($file)) {
        $line = fgets($file);
        if ($line !== false) {
            echo nl2br($line);
        }
    }

    fclose($file);
} else {
    echo "Failed to open the file.";
}
?>

