<?php
include 'config/db.php';

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

if(mysqli_num_rows($check) > 0)
{
    echo json_encode(['status' => 'error', 'message' => 'Email already exists!']);
    exit();
}

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    if(mysqli_query($conn,$sql))
{
    echo json_encode(['status' => 'success', 'message' => 'Account created successfully! 🎉']);
    exit();
}
else
{
    echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    exit();
}
}
?>