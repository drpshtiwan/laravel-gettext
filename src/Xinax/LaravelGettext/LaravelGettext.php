<?php

declare(strict_types=1);

namespace Xinax\LaravelGettext;

use Xinax\LaravelGettext\Composers\LanguageSelector;
use Xinax\LaravelGettext\Translators\TranslatorInterface;
use Xinax\LaravelGettext\Exceptions\MissingPhpGettextModuleException;
use Xinax\LaravelGettext\Exceptions\LocaleNotSupportedException;

class LaravelGettext
{
    /**
     * Translator handler
     *
     * @var TranslatorInterface
     */
    protected $translator;
    
    /**
     * @var string
     */
    protected $encoding = 'UTF-8';
    
    /**
     * @param TranslatorInterface $gettext
     * @throws MissingPhpGettextModuleException
     */
    public function __construct(TranslatorInterface $gettext)
    {
        $this->translator = $gettext;
    }

    /**
     * Get the current encoding
     *
     * @return string
     */
    public function getEncoding()
    {
        return $this->translator->getEncoding();
    }

    /**
     * Set the current encoding
     *
     * @param string $encoding
     * @return $this
     */
    public function setEncoding($encoding)
    {
        $this->encoding = $encoding;
        return $this;
    }

    /**
     * Gets the Current locale.
     *
     * @return string
     */
    public function getLocale()
    {
        return $this->translator->getLocale();
    }

    /**
     * Set current locale
     *
     * @param string $locale
     * @return $this
     * @throws LocaleNotSupportedException
     * @throws \Exception
     */
    public function setLocale($locale)
    {
        if ($locale != $this->getLocale()) {
            $this->translator->setLocale($locale);
        }

        return $this;
    }

    /**
     * Get the language portion of the locale
     * (ex. en_GB returns en)
     *
     * @param string|null $locale
     * @return string|null
     */
    public function getLocaleLanguage($locale = null)
    {
        if (is_null($locale)) {
            $locale = $this->getLocale();
        }

        $localeArray = explode('_', $locale);

        if (!isset($localeArray[0])) {
            return null;
        }

        return $localeArray[0];
    }

    /**
     * Get the language selector object
     *
     * @param array $labels
     * @return LanguageSelector
     */
    public function getSelector($labels = [])
    {
        return LanguageSelector::create($this, $labels);
    }

    /**
     * Sets the current domain
     * 
     * @param string $domain
     * @return $this
     */
    public function setDomain($domain)
    {
        $this->translator->setDomain($domain);
        return $this;
    }

    /**
     * Returns the current domain
     *
     * @return string
     */
    public function getDomain()
    {
        return $this->translator->getDomain();
    }

    /**
     * Translates a message with the current handler
     *
     * @param string $message
     * @return string
     */
    public function translate($message)
    {
        return $this->translator->translate($message);
    }

    /**
     * Translates a plural string with the current handler
     *
     * @param string $singular
     * @param string $plural
     * @param int $count
     * @return string
     */
    public function translatePlural($singular, $plural, $count)
    {
        return $this->translator->translatePlural($singular, $plural, $count);
    }

    /**
     * Returns the translator.
     *
     * @return TranslatorInterface
     */
    public function getTranslator()
    {
        return $this->translator;
    }

    /**
     * Sets the translator
     *
     * @param TranslatorInterface $translator
     * @return $this
     */
    public function setTranslator(TranslatorInterface $translator)
    {
        $this->translator = $translator;
        return $this;
    }

    /**
     * Returns supported locales
     *
     * @return array
     */
    public function getSupportedLocales()
    {
        return $this->translator->supportedLocales();
    }

    /**
     * Indicates if given locale is supported
     *
     * @param string $locale
     * @return bool
     */
    public function isLocaleSupported($locale)
    {
        return $this->translator->isLocaleSupported($locale);
    }
}
