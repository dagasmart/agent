<?php

use DagaSmart\Agent\Http\Controllers;
use DagaSmart\Agent\Http\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Routing\Router;
use DagaSmart\BizAdmin\Middleware\Permission;
use DagaSmart\BizAdmin\Middleware\Authenticate;


//需登录与鉴权
Route::group([
    'prefix' => '', //需要时可填
    'middleware' => [
        Middleware\Middleware::class,
    ],
], function (Router $router) {
    $router->get('agent', [Controllers\AgentController::class, 'index']);

    //resource必须放最后面
    $router->resource('agent', Controllers\AgentController::class);
});

//免登录无限制
//Route::get('agent', [Controllers\AgentController::class, 'index'])->withoutMiddleware([Authenticate::class, Permission::class]);
