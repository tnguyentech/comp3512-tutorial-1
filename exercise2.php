<?php
$filename = "happy.jpg";
$alt = "happy life";
$classname = "box";

// 1) String concatenation
echo "<img src='images/" . $filename . "' alt='" . $alt . "' class='" . $classname . "' />";

// 2) Embedded variables inside double quotes
echo "<br>"; // line break
echo "<img src=\"images/$filename\" alt=\"$alt\" class=\"$classname\" />";
?>