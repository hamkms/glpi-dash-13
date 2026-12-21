<?php

Session::checkLoginUser();
Session::checkRight("profile", READ);

include 'index1.php';
