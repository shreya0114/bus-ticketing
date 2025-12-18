<?php
include 'session_setup.php';

$host = "localhost";       
$user = "root";            
$pass = "";                
$db   = "bus_system";   

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT id, fullname, email, password FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    
    if (password_verify($password, $row['password'])) {

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['email'] = $row['email'];

        if (isset($_SESSION['redirect_url'])) {
            $url = $_SESSION['redirect_url'];
            unset($_SESSION['redirect_url']);
            header("Location: " . $url);
        } else {
            header("Location: index.php");
        }
        exit();

    } else {
        echo "<script>
                alert('Incorrect password!');
                window.location.href='login.html';
              </script>";
    }

} else {
    echo "<script>
            alert('No account found with this email!');
            window.location.href='login.html';
          </script>";
}

$stmt->close();
$conn->close();
?>
