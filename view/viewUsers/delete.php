<?php
ob_start();
require_once('../../controller/userController.php');
(new UserController())->delete();
ob_end_flush();