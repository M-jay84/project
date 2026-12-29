<?php
declare(strict_types=1);
use App\Libs\Auth;
use App\Libs\Session;

if (Auth::check()) redirect('admin');
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify()) {
        http_response_code(419);
        $error = 'Your session expired. Refresh the page and try again.';
    } else {
        $identity = is_string($_POST['identity'] ?? null) ? $_POST['identity'] : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        try {
            if (Auth::login($identity, $password)) redirect('admin');
            $error = 'The sign-in details were not recognised, or sign-in is temporarily unavailable.';
        } catch (Throwable $exception) {
            error_log('Authentication error: ' . $exception->getMessage());
            $error = 'Sign-in is temporarily unavailable. Please try again later.';
        }
    }
}
view('Auth/login', ['pageTitle'=>'Staff sign in','error'=>$error,'flashError'=>Session::pullFlash('error')], null);
