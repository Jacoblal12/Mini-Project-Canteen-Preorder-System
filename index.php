<?php
foreach (scandir('.') as $file) {
    if ($file === '.' || $file === '..') continue;
    echo "<a href='$file'>$file</a><br>";
}
?>