<?php

namespace App\Enums;

enum SettingInputsTypes: string
{
    case TEXT = 'text';
    case CHECKBOX = 'checkbox';
    case RADIO = 'radio';
    case TEXTAREA = 'textarea';
    case FILE = 'file';
    case SELECT = 'select';
    case SUMMERNOTE = 'summernote';
    case REPEATER = 'repeater';
    case DATE = 'date';

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }
}
