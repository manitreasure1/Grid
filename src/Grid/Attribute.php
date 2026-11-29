<?php
namespace Grid\Attribute;

#[\Attribute(Attribute::TARGET_FUNCTION)]
class Header{
    public function __construct(string $key){}
}

#[\Attribute(Attribute::TARGET_FUNCTION)]
class Path{

    public function __construct(string $pathCls){}
}

#[\Attribute(Attribute::TARGET_FUNCTION)]
class Cookies{
    public function __construct(string $key){}

}

#[\Attribute(Attribute::TARGET_FUNCTION)]
class Query{
    public function __construct(string $QueryCls){}

}


#[\Attribute(Attribute::TARGET_PROPERTY)]
class Field{
    public function __construct(?string $format, ?string $description, ?string $example){}

}

#[\Attribute(Attribute::TARGET_PROPERTY)]
class Sensitive{}


#[\Attribute(Attribute::TARGET_FUNCTION)]
class Docs{
    public function __construct(?string $summary, ?string $description, ?array $tags, ?bool $deprecated){}

}