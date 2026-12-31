
<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {

   $name = $_POST['name'];
   $email = $_POST['email'];
   $topic = $_POST['topic'];
   $message = $_POST['message'];

    
    if (empty($name) || empty($email) ||
        empty($topic) || empty($message)) {

        echo "Please fill in all fields.";

    }

    
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "Please enter a valid email address.";

    }

    
    else {

        echo "<h2>Thank you " .
        htmlspecialchars($name) . "!</h2>";

        echo "<p>Your message has been received successfully.</p>";

        echo "<p>Topic: " .
        htmlspecialchars($topic) . "</p>";

    }

} else {

    echo "Please submit the contact form first.";

}

?>
