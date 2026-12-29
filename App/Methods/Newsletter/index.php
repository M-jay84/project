<?php
declare(strict_types=1);
use App\Libs\Session;
view('Newsletter/index',['pageTitle'=>'Newsletter','flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'main');
