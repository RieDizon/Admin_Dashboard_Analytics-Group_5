
<?php
require_once(__DIR__ . "/../auth/require_login.php");
include(__DIR__ . "/../config/database.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=students.xls");

$sql="SELECT * FROM students";
$result=mysqli_query($conn,$sql);

echo "ID\tName\tCourse\n";

while($row=mysqli_fetch_assoc($result)){
echo $row['id']."\t".$row['name']."\t".$row['course']."\n";
}
exit();
?>
