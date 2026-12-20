<?php
// Plugin-level authorization gate: login + dashboard profile READ.
// Include at the top of every routable plugin page/partial (H5 fix).
Session::checkLoginUser();
Session::checkRight("profile", READ);