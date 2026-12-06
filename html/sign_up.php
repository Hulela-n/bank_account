<?php

session_start(); 

$name = $_POST["name"];
$surname = $_POST["surname"];
$password = $_POST["pin"];
$confirm = $_POST["pin2"];


if ($password !== $confirm) {
    header("Refresh: 1; url=sign_up.html");
    echo "<p>Pins do not match</p>";
    exit();
}


$conn = pg_connect("
    host=localhost
    port=5433
    dbname=bank
    user=php_backend
    password=php_backend
");

if (!$conn) {
    die("Could not process query. Please try again");
}



$sql = "select * from bankapp.user_profile where user_name = '$name' and user_surname = '$surname' and user_password = $password";

$result = pg_query(
    $conn, 
    $sql
);

if (pg_num_rows($result) > 0) {
    header("Location: home.html");
}
else { 
    $sql = "call bankapp.usp_insert_profile('$name', '$surname', $password)";

    $result = pg_query(
        $conn, 
        $sql
    );

    if ($result) {
        header("Location: home.html");
        pg_close($conn);
    }
    else { 
        echo "Insert failed";
        pg_close($conn);
    }
}

?>