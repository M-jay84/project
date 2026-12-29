<?php
declare(strict_types=1);
use App\Libs\Auth;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) { http_response_code(419); exit('Invalid request.'); }
Auth::logout();
redirect('auth/login');
