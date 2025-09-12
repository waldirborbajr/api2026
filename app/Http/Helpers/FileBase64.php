<?php

namespace App\Http\Helpers;

use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileBase64
{
    private $extension;
    private $file;
    private $fileDecoded;
    private $nameFile;

    public function setBase64($file)
    {
        $file64 = preg_replace('#^data:.*/\w+;base64,#i', '', $file);

        $this->file = $file;
        $this->fileDecoded = base64_decode($file64);
        $this->setExtension();
        $this->setName();

        return $this;
    }

    public function setExtension()
    {
        if (!empty($extension)) {
            $this->extension = $extension;
        } else {
            $file = explode(':', $this->file);
            $file = explode('/', $file[1]);
            $fileType = explode(';', $file[1]);

            $this->extension = $fileType[0];
        }
    }

    public function getFile()
    {
        return $this->fileDecoded;
    }

    public function getExtension()
    {
        return $this->extension;
    }

    public function setName()
    {
        $this->nameFile = Str::random(40) . '.' . $this->extension;
    }

    public function getName()
    {
        return $this->nameFile;
    }

    public function save($path)
    {
        Storage::disk('public')->put($path, $this->fileDecoded);
        return $path;
    }
}
