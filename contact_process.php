<?php
include 'includes/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, phone, message) 
            VALUES ('$name', '$email', '$phone', '$message')";

    if ($conn->query($sql) === TRUE) {
        // Success alert aur redirect
        echo "<script>
                alert('Message sent successfully!');
                window.location.href='contact.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Error: " . $conn->error . "');
                window.location.href='contact.php';
              </script>";
        exit;
    }
}
?>
