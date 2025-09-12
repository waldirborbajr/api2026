<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

trait Serialize
{
    public function serialize()
    {
        if (isset($this)) {
            $data = json_decode($this);
            return (object) $data;
        }

        return null;
    }
}
