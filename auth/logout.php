<?php

session_start();

session_unset();
session_destroy();

header("Location: /inventory_management_system_v2/auth/login.php");
exit();