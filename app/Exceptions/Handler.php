<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $exception
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function render($request, Throwable $exception)
    {
        // Periksa apakah exception adalah HttpException
        if ($exception instanceof HttpException) {
            if ($exception->getStatusCode() === 404) {
                // Menampilkan view custom untuk error 404
                return response()->view('layouts.404', [], 404);
            }
        }

        // Gunakan render bawaan untuk exception lainnya
        return parent::render($request, $exception);
    }
}
