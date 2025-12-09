<?php
/** @var \Laravel\Lumen\Routing\Router $router */

$router->group(['prefix' => 'api/auth'], function () use ($router) {
    $router->post('register', 'AuthController@register');
    $router->post('login',    'AuthController@login');
    $router->post('refresh',   'AuthController@refresh');
    $router->post('logout',   ['middleware' => 'auth:api', 'uses' => 'AuthController@logout']);
    $router->get('me',        ['middleware' => 'auth:api', 'uses' => 'AuthController@me']);
});
