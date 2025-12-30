<?php

namespace App\Traits;

trait TableAction
{
    public static function manuscript_dowload($record,$collection){
        $media      = ($record->getMedia($collection)[0]);
        return response()->download($media->getPath(), $media->file_name);
    }

}
