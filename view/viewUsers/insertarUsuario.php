<?php
ob_start();
require_once('../../controller/userController.php');
(new UserController())->store();
ob_end_flush();
?>