<?php
namespace App\Controllers\Auth;
use App\Core\Request;
class Logout
{
    public function index()
    {
        $request = new Request();
        if ($request->isPost())
         {
            session_destroy();
            redirect('/login');
        }
        else
        {
            redirect('/home');
        }
    }
}