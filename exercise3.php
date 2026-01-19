<?php
$url = "https://www.google.com";
$linkText = "Visit Google";
$target = "_blank";

// 1) String concatenation
echo "<a href=\"" . $url . "\" target=\"" . $target . "\">" . $linkText . "</a>";

echo "<br>"; // line break

// 2) Embedded variables (inside double quotes)
echo "<a href=\"$url\" target=\"$target\">$linkText</a>";
?>
