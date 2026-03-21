<?php
echo "<pre>";
echo shell_exec("python --version 2>&1");
echo "\n----\n";
echo shell_exec("python farmer/crop_prediction.py 2>&1");
echo "</pre>";
