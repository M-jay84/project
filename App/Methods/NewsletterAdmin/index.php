<?php
declare(strict_types=1);
use App\Libs\Auth;use App\Libs\DB;use App\Libs\Session;
Auth::requirePermission('newsletter.manage');
$campaigns=DB::fetchAll('SELECT id,section,title,subject,status,created_at FROM newsletter_campaigns ORDER BY created_at DESC LIMIT 100');
$counts=DB::fetchAll('SELECT contact_type,status,COUNT(*) AS total FROM newsletter_contacts GROUP BY contact_type,status');
view('NewsletterAdmin/index',['pageTitle'=>'Newsletter campaigns','campaigns'=>$campaigns,'counts'=>$counts,'flashSuccess'=>Session::pullFlash('success'),'flashError'=>Session::pullFlash('error')],'admin');
