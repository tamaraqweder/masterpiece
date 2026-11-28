<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php', //ملف مسارات الصفحات موجود في web.php.
        api: __DIR__.'/../routes/api.php', //ملفات مسارات في api
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->statefulApi(); //سمح للـ API باستخدام الـ Session.

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class, //كل م تشوف كلمة admin داخل الروات روح نفذ هاد الملف
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

    //sactcum هي اداه بتحمي ال api وكمان بتححقق من هوية المستخدم الي بطل بالبيانات 