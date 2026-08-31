<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../classes/Skill.php";
$skill  = new Skill();
$skills = $skill->getAll();

echo json_encode(array("success" => true, "data" => $skills));
?>