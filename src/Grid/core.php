<?php

namespace Grid\Http;

/**
 * Main class object,
 * it contains all the neccessary boilerplate to map routes lifecycle and make request
 */
class Grid{
    public function configure(
        ?string $appName,
        ?string $version,
        string $debug = true,
        ){}

    /**
     * ### Make get request shortcut for `GET`
     * This method forbids body
     * ```php
     * Grid::get("/", function(){
     *  return ["message"=>"Welcome Home"]
     * });
     * ```
     */
    public static function get(string $url, callable $func){}
    public static function post(string $url, callable $func){}
    public static function put(string $url, callable $func){}
    public static function patch(string $url, callable $func){}
    public static function delete(string $url, callable $func){}
}