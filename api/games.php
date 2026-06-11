<?php

require '../config/database.php';

$sql = "SELECT * FROM games";

$data = $pdo->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);