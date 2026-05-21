<?php

declare(strict_types=1);

namespace ElementareTeilchen\Logmodifier\Log\Processor;

use TYPO3\CMS\Core\Log\LogRecord;
use TYPO3\CMS\Core\Log\Processor\AbstractProcessor;

/**
 * Removes throwable exceptions from log context unless full logging is enabled.
 */
final class CompactExceptionProcessor extends AbstractProcessor
{
    private string $fullLogEnvVar = 'TYPO3_FULL_LOG';

    public function setFullLogEnvVar(string $fullLogEnvVar): self
    {
        $this->fullLogEnvVar = $fullLogEnvVar;
        return $this;
    }

    public function processLogRecord(LogRecord $logRecord): LogRecord
    {
        if (filter_var(getenv($this->fullLogEnvVar), FILTER_VALIDATE_BOOLEAN)) {
            return $logRecord;
        }

        $data = $logRecord->getData();
        $exception = $data['exception'] ?? null;
        if (!$exception instanceof \Throwable) {
            return $logRecord;
        }

        $logRecord->setMessage(sprintf(
            '%s - in file %s:%s',
            $logRecord->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
        ));

        unset($data['exception']);
        $logRecord->setData($data);

        return $logRecord;
    }
}
