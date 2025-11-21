<?php
echo "Default PHP date: " . date("Y-m-d H:i:s") . "<br>";
date_default_timezone_set("Asia/Kolkata");
echo "After setting timezone: " . date("Y-m-d H:i:s");
