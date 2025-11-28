<?php
session_start();
session_unset();
session_destroy();
// Quay về trang index.php
header("Location:index.php");
exit();
