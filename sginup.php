<?php

 header("access-control-allow-origin: *");
 header("access-control-allow-methods: POST");
if (isset($_POST['name']) && isset($_POST['conect']) && isset($_POST['email']) && isset($_POST['address']) && isset($_POST['password'])) {

    $name = $_POST['name'];
    $conect = $_POST['conect'];
    $email = $_POST['email'];
    include 'conection.php';
    $checkSql = "SELECT * FROM users WHERE email=?";
    $checkStmt = mysqli_prepare($con, $checkSql);
    if ($checkStmt) {
        mysqli_stmt_bind_param($checkStmt, "s", $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);
        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $data = [
                'success' => false,
                'message' => 'Email already exists'
            ];
            echo json_encode($data);
            mysqli_stmt_close($checkStmt);
            mysqli_close($con);
            exit();
        }
        mysqli_stmt_close($checkStmt);
    } else {
        $data = [
            'success' => false,
            'message' => 'Failed to prepare check statement: ' . mysqli_error($con)
        ];
        echo json_encode($data);
        mysqli_close($con);
        exit();
    }
    $sql = "INSERT INTO users (name, conect, email, address, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    $sql = "INSERT INTO users (name, conect, email, address, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $name, $conect, $email, $address, $password);

        if (mysqli_stmt_execute($stmt)) {
            $data = [
                'success' => true,
                'message' => 'User registered successfully'
            ];
        } else {
            $data = [
                'success' => false,
                'message' => 'Error: ' . mysqli_error($con)
            ];
        }

        mysqli_stmt_close($stmt);
    } else {
        $data = [
            'success' => false,
            'message' => 'Failed to prepare statement: ' . mysqli_error($con)
        ];
    }

    mysqli_close($con);

    echo json_encode($data);
} else {
    $data = [
        'success' => false,
        'message' => 'All fields are required'
    ];
    echo json_encode($data);
}
   