<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class BaseController extends Controller
{
    /**
     * Flash a success message to the session.
     *
     * @param string $message
     * @return void
     */
    protected function flashSuccess(string $message): void
    {
        Session::flash('success', $message);
    }

    /**
     * Flash an error message to the session.
     *
     * @param string $message
     * @return void
     */
    protected function flashError(string $message): void
    {
        Session::flash('error', $message);
    }

    /**
     * Flash a warning message to the session.
     *
     * @param string $message
     * @return void
     */
    protected function flashWarning(string $message): void
    {
        Session::flash('warning', $message);
    }

    /**
     * Flash an info message to the session.
     *
     * @param string $message
     * @return void
     */
    protected function flashInfo(string $message): void
    {
        Session::flash('info', $message);
    }
}
