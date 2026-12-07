<?php

namespace Ext;

class Number
{
    public static function number($_number, $_precision = 2)
    {
        $number = str_replace(' ', '', $_number ?? '');

        if (stripos($number, 'e') !== false) {
            $number = round((float) str_replace(',', '.', $number), $_precision);

        } else {
            $number = (float) preg_replace(
                '/^([0-9\-]+)[.,]([0-9]{1,' . $_precision . '}).*$/',
                '\1.\2',
                $number
            );
        }

        if ((float) $number == (int) $number)
            $number = (int) $number;

        return $number;
    }

    public static function isInteger($_num)
    {
        return $_num == '0' || (bool) preg_match('/^-?[1-9][0-9]*$/', $_num ?? '');
    }

    public static function isFloat($_num)
    {
        return $_num == '0' || (bool) preg_match('/^-?[0-9]+\.[0-9]+$/', $_num ?? '');
    }

    public static function isNumber($_number)
    {
        return strlen($_number ?? '') < 12 && (
            static::isInteger($_number) ||
            static::isFloat($_number)
        );
    }

    public static function format($_number, $_decimals = null)
    {
        return static::isInteger($_number)
             ? number_format($_number, 0, '.', ' ')
             : static::formatDecimal($_number, $_decimals);
    }

    public static function formatDecimal($_number, $_decimals = null)
    {
        return number_format(
            $_number ?? 0,
            is_null($_decimals) ? 2 : $_decimals, ',',
            ' '
        );
    }
}
