<?php
try {
    //db connection
    $dbConnection = require 'dbConnection.php';
    $select_query = "select * from `task4`";
    $stmt = $db->prepare($select_query);
    $res = $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

    echo "<table border='2px'> <th>ID</th>
                <th>First Name</th>  <th>Last Name</th>  <th>Address</th>   <th>Gender</th>  <th>Email</th> <th>View</th> <th>Edit</th> <th>Delete</th>";

    foreach ($rows as $r) {
        echo "<tr> <td>" . (int) $r->ID . "</td> <td>" . e($r->fname) . "</td> <td>" . e($r->lname) . "</td> <td>" . e($r->address) . "</td> <td>" . e($r->gender) . "</td> <td>" . e($r->email) . "</td> ";
        echo "<td> <a href='viewUser.php?id=" . (int) $r->ID . "'> View</a> </td>
                <td> <a href='edit.php?id=" . (int) $r->ID . "'> Edit</a> </td>
                <td> <a href='deleteUser.php?id=" . (int) $r->ID . "'> Delete</a> </td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo $e->getMessage();
}
?>

<!DOCTYPE HTML>
<html>

<head>
    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>
</head>