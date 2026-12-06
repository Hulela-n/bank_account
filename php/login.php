<?php
$name = $_POST["name"];
$surname = $_POST["surname"];
$password = $_POST["pin"];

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

$sql = "call bankapp.usp_insert_profile('$name', '$surname', $password)";

$result = pg_query(
    $conn, 
    $sql
);

if ($result) {
    echo "Query executed succesffuly ";
}
else { 
    echo "Insert failed";
}

pg_close($conn)

?>