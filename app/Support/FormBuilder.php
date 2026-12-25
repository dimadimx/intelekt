<?php

namespace App\Support;

use Illuminate\Support\Facades\URL;

/**
 * Lightweight replacement for the Form facade used by the legacy Blade views.
 */
class FormBuilder
{
    protected $model = null;

    public function open(array $options = [])
    {
        $method = strtoupper($options['method'] ?? 'POST');
        $attributes = $options;
        unset($attributes['route'], $attributes['action'], $attributes['url'], $attributes['method'], $attributes['files']);

        $attributes['method'] = in_array($method, ['GET', 'POST'], true) ? $method : 'POST';
        $attributes['action'] = $this->resolveAction($options);

        if (! empty($options['files'])) {
            $attributes['enctype'] = 'multipart/form-data';
        }

        $html = '<form'.$this->attributes($attributes).'>';
        $html .= csrf_field();

        if (! in_array($method, ['GET', 'POST'], true)) {
            $html .= method_field($method);
        }

        return $html;
    }

    public function model($model, array $options = [])
    {
        $this->model = $model;

        return $this->open($options);
    }

    public function close()
    {
        $this->model = null;

        return '</form>';
    }

    public function label($name, $value = null, array $options = [])
    {
        $options['for'] = $options['for'] ?? $name;

        return '<label'.$this->attributes($options).'>'.e($value ?? $name).'</label>';
    }

    public function text($name, $value = null, array $options = [])
    {
        return $this->input('text', $name, $value, $options);
    }

    public function email($name, $value = null, array $options = [])
    {
        return $this->input('email', $name, $value, $options);
    }

    public function password($name, array $options = [])
    {
        return $this->input('password', $name, null, $options);
    }

    public function number($name, $value = null, array $options = [])
    {
        return $this->input('number', $name, $value, $options);
    }

    public function hidden($name, $value = null, array $options = [])
    {
        return $this->input('hidden', $name, $value, $options);
    }

    public function checkbox($name, $value = '1', $checked = null, array $options = [])
    {
        $options['type'] = 'checkbox';
        $options['name'] = $name;
        $options['value'] = $value;

        $old = old($name);
        $modelValue = data_get($this->model, $name);
        $isChecked = $old !== null
            ? in_array((string) $value, (array) $old, true)
            : ($checked !== null ? (bool) $checked : (bool) $modelValue);

        if ($isChecked) {
            $options['checked'] = 'checked';
        }

        return '<input'.$this->attributes($options).'>';
    }

    public function submit($value, array $options = [])
    {
        $options['type'] = 'submit';

        return '<button'.$this->attributes($options).'>'.e($value).'</button>';
    }

    public function button($value, array $options = [])
    {
        $options['type'] = $options['type'] ?? 'button';

        return '<button'.$this->attributes($options).'>'.$value.'</button>';
    }

    protected function input($type, $name, $value, array $options)
    {
        $options['type'] = $type;
        $options['name'] = $name;
        $options['id'] = $options['id'] ?? $name;

        $old = old($name);
        $resolved = $old !== null
            ? $old
            : ($this->model !== null && data_get($this->model, $name) !== null
                ? data_get($this->model, $name)
                : $value);

        if ($resolved !== null) {
            $options['value'] = $resolved;
        }

        return '<input'.$this->attributes($options).'>';
    }

    protected function resolveAction(array $options)
    {
        if (isset($options['route'])) {
            $route = is_array($options['route']) ? $options['route'] : [$options['route'], []];

            return URL::route($route[0], $route[1] ?? []);
        }

        if (isset($options['action'])) {
            return URL::action($options['action']);
        }

        if (isset($options['url'])) {
            return url($options['url']);
        }

        return url()->current();
    }

    protected function attributes(array $attributes)
    {
        $html = '';

        foreach ($attributes as $key => $value) {
            if ($value === null || $value === false) {
                continue;
            }

            if ($value === true) {
                $html .= ' '.e($key).'="'.e($key).'"';
            } else {
                $html .= ' '.e($key).'="'.e($value).'"';
            }
        }

        return $html;
    }
}
