<?php

declare(strict_types=1);

use Xinax\LaravelGettext\LaravelGettext;

if (!function_exists('_i')) {
    /**
     * Translate a formatted string based on printf formats
     * Can be use an array on args or use the number of the arguments
     *
     * @param string $message The message to translate
     * @param array|string|int|float|bool|null $args The tokens values used inside the $message
     * @return string The message translated and formatted
     */
    function _i(string $message, mixed $args = null): string
    {
        /** @var LaravelGettext $translator */
        $translator = app(LaravelGettext::class);
        $translation = $translator->translate($message);

        if ($translation !== '') {
            if ($args !== null) {
                if (!is_array($args)) {
                    $args = array_slice(func_get_args(), 1);
                }
                $translation = vsprintf($translation, $args);
            }

            return $translation;
        }

        return $message;
    }
}

if (!function_exists('__')) {
    /**
     * Translate a formatted string based on printf formats
     * Can be use an array on args or use the number of the arguments
     *
     * @param string $message The message to translate
     * @param array|string|int|float|bool|null $args The tokens values used inside the $message
     * @return string The message translated and formatted
     */
    function __(string $message, mixed $args = null): string
    {
        return _i($message, $args);
    }
}

if (!function_exists('_')) {
    /**
     * Generic translation function
     *
     * @param string $message The message to translate
     * @param array|string|int|float|bool|null $args The tokens values used inside the $message
     * @return string The message translated and formatted
     */
    function _(string $message, mixed $args = null): string
    {
        return _i($message, $args);
    }
}

if (!function_exists('_n')) {
    /**
     * Translate a formatted pluralized string based on printf formats
     * Can be use an array on args or use the number of the arguments
     *
     * @param string $singular The singular message to be translated
     * @param string $plural The plural message to be translated if the $count > 1
     * @param int $count The number of occurrence to be used to pluralize the $singular
     * @param array|string|int|float|bool|null $args The tokens values used inside $singular or $plural
     * @return string The message translated, pluralized and formatted
     */
    function _n(string $singular, string $plural, int $count, mixed $args = null): string
    {
        /** @var LaravelGettext $translator */
        $translator = app(LaravelGettext::class);
        $message = $translator->translatePlural($singular, $plural, $count);

        if ($args !== null) {
            if (!is_array($args)) {
                $args = array_slice(func_get_args(), 3);
            }
            return vsprintf($message, $args);
        }

        return $message;
    }
}

if (!function_exists('_s')) {
    /**
     * Translate a formatted pluralized string based on printf formats mixed with the Symfony format
     * Can be use an array on args or use the number of the arguments
     *
     * <b>Only works if Symfony is the used backend</b>
     *
     * @param string $message The one line message containing the different pluralization separated by pipes
     *                       See Symfony translation documentation
     * @param int $count The number of occurrence to be used to pluralize the $singular
     * @param array|string|int|float|bool|null $args The tokens values used inside $singular or $plural
     * @return string The message translated, pluralized and formatted
     */
    function _s(string $message, int $count, mixed $args = null): string
    {
        /** @var LaravelGettext $translator */
        $translator = app(LaravelGettext::class);
        $message = $translator->getTranslator()->translatePluralInline($message, $count);

        if ($args !== null) {
            if (!is_array($args)) {
                $args = array_slice(func_get_args(), 2);
            }
            return vsprintf($message, $args);
        }

        return $message;
    }
}
