<?php

namespace App\Support\Facades;

use App\Support\FormBuilder;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string open(array $options = [])
 * @method static string model($model, array $options = [])
 * @method static string close()
 * @method static string label($name, $value = null, array $options = [])
 * @method static string text($name, $value = null, array $options = [])
 * @method static string email($name, $value = null, array $options = [])
 * @method static string password($name, array $options = [])
 * @method static string number($name, $value = null, array $options = [])
 * @method static string hidden($name, $value = null, array $options = [])
 * @method static string checkbox($name, $value = '1', $checked = null, array $options = [])
 * @method static string submit($value, array $options = [])
 * @method static string button($value, array $options = [])
 *
 * @see \App\Support\FormBuilder
 */
class Form extends Facade
{
    protected static function getFacadeAccessor()
    {
        return FormBuilder::class;
    }
}
