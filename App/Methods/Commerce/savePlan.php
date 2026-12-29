<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\AuditLog;use App\Libs\DB;use App\Libs\Session;use App\Libs\ContentManager;
$actor=Auth::requirePermission('commerce.manage');if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_verify()){http_response_code(419);exit('Invalid request.');}
$name=trim((string)($_POST['name']??''));$description=trim((string)($_POST['description']??''));$amount=filter_var($_POST['amount_minor']??null,FILTER_VALIDATE_INT);$interval=(string)($_POST['billing_interval']??'month');$currency=(string)($_POST['currency']??'GBP');
if($name===''||mb_strlen($name)>120||$amount===false||$amount<0||$amount>100000000||!in_array($interval,['month','year'],true)||!in_array($currency,['GBP','EUR','USD'],true)){Session::flash('error','Check the membership plan details and try again.');redirect('commerce');}
$slug=ContentManager::slugify((string)($_POST['slug']??$name));$base=$slug;$n=2;while(DB::fetch('SELECT id FROM membership_plans WHERE slug=?',[$slug])!==null)$slug=$base.'-'.$n++;
$id=DB::insert('INSERT INTO membership_plans (name,slug,description,currency,amount_minor,billing_interval,is_active) VALUES (?,?,?,?,?,?,1)',[$name,$slug,$description,$currency,$amount,$interval]);
AuditLog::write((int)$actor['id'],'commerce.membership_plan_created','membership_plan',(int)$id);Session::flash('success','Membership plan saved. Checkout is not active.');redirect('commerce');
