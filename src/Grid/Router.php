<?php

namespace Grid\Router;
abstract class ApiGroup{
    public static array $routes = [];
    public static function get(string $url, callable $func){}
    public static function post(string $url, callable $func){}
    public static function put(string $url, callable $func){}
    public static function patch(string $url, callable $func){}
    public static function delete(string $url, callable $func){}
}