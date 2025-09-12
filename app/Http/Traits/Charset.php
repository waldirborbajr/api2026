<?php

namespace App\Http\Traits;

trait Charset
{
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);
        $value = utf8_encode($value);
    }

    public function setAttribute($key, $value)
    {
        $value = utf8_decode($value);

        return parent::setAttribute($key, $value);
    }

    public function toArray()
    {
        $array = parent::toArray();
        foreach ($array as $key => $attribute) {
            $array[$key] = utf8_encode($attribute);
        }
        return $array;
    }
}
