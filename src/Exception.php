<?php declare(strict_types=1);

namespace Reymon;

class Exception extends \Exception
{
    public function __construct(string $message = '', int $code = 0, ?\Throwable $previous = null, ?string $file = null, ?int $line = null)
    {
        $this->file = $file ?: $this->file;
        $this->line = $line ?: $this->line;
        parent::__construct($message, $code, $previous);
    }

    private static function throwable(string $message)
    {
        return new static($message, 0, null, 'Reymon', 1);
    }

    /**
     * Complain about missing extensions.
     *
     * @param string $extensionName Extension name
     */
    public static function extension(string $extensionName): self
    {
        $message = \sprintf('Extension %s required', $extensionName);
        return static::throwable($message);
    }

    /**
     * Complain about undefined method.
     *
     * @param string $className Class name
     * @param string $methodName Method name
     */
    public static function undefinedMethod(string $className, string $methodName): self
    {
        $message = \sprintf('Call to undefined method %s::%s', $className, $methodName);
        return static::throwable($message);
    }

    /**
     * Complain about undefined method.
     *
     */
    public static function systemOs(): self
    {
        $message = 'Unfortunately for now Linux Os required';
        return static::throwable($message);
    }
}
