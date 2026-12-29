<?php
declare(strict_types=1);
use App\Libs\DB;
$plans=DB::fetchAll('SELECT name,slug,description,currency,amount_minor,billing_interval FROM membership_plans WHERE is_active=1 ORDER BY amount_minor,name');
view('Membership/index',['pageTitle'=>'Membership','plans'=>$plans],'main');
