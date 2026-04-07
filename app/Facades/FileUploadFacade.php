<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Class FileUploadFacade
 *
 * @method static mixed someMethod() Example method to demonstrate calling a method via the facade.
 *
 * @package App\Facades
 */
class FileUploadFacade extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'file-upload';
    }
}
