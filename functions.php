<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['first_name'])) {
        $f_name = $_POST['first_name'];
        $l_name = $_POST['last_name'];
        $emi = $_POST['email'];
        $pass = $_POST['password'];
        
        if (empty($f_name) || empty($l_name) || empty($emi) || empty($pass)) {
            $echo = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Fill in the forms</div>";
        } else if (!isset($_POST['terms'])) {
            $echo = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>You must accept the terms</div>";
        } else if (strlen($pass) < 8) {
            $echo = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Password must be at least 8 characters</div>";
        } else {
            $passh = sha1($pass);
            
            $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $f_name, $l_name, $emi, $passh);
            
            if ($stmt->execute()) {
                $echo = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Registration successful</div>";
            } else {
                $echo = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Registration failed</div>";
            }
            $stmt->close();
        }
        
    } else {
        $emi = $_POST['email'];
        $pass = $_POST['password'];
        
        if (empty($emi) || empty($pass)) {
            $login = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>Fill in the forms</div>";
        } else {
            $passh = sha1($pass);
            
            $sql = "SELECT id FROM users WHERE email = ? AND password = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $emi, $passh);
            $stmt->execute();
            $stmt->store_result();
            
            if ($stmt->num_rows > 0) {
                $stmt->bind_result($user_id);
                $stmt->fetch();

                $_SESSION['logged_in'] = true;
                $_SESSION['premium'] = false; 
                $login = "<div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4'>Login successful</div>";
                header("Location: yoga.php");
                exit();
            } else {
                $login = "<div class='bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4'>email or password incorrect!</div>";
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>