<?php
ob_start();
require_once('../../controller/userController.php');
(new UserController())->authenticate();
ob_end_flush();
