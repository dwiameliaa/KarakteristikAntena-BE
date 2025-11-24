<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        //
    }

    /**
     * Redirection when user is not authenticated.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return redirect()->guest('/login')->with('error', 'Silakan login terlebih dahulu.');
    }
}
