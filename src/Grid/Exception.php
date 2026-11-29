<?php

namespace Grid\Exception;

class ProblemDetail{
    public string $title;
    public string $detail;
    public int $status;
    public ?string $instance;
    public ?array $extension;

}

class HTTPException extends \Exception{

    public static function BAD_REQUEST(){}
    public static function UNAUTHORIZE(){}
    public static function NOT_FOUND(){}
    public static function FORBIDDEN(){}
    public static function INTERNAL_SERVER_ERROR(){}

}


