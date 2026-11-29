<?php
namespace Grid\Response;

class Response{
    public static function OK(array $data, ?string $resClass, ?array $headers){ }
    public static function CREATED(array $data, ?string $resClass, ?array $headers){ }
    public static function ACCEPTED(array $data, ?string $resClass, ?array $headers){ }
    public static function NO_CONTENT(?array $headers){ }
}

