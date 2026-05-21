<?php

declare(strict_types=1);

namespace ElementareTeilchen\Logmodifier\Log\Processor;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\Uri;
use TYPO3\CMS\Core\Log\LogRecord;
use TYPO3\CMS\Core\Log\Processor\AbstractProcessor;

/**
 * Adds the current request URL to the human-readable log message.
 */
final class RequestUrlProcessor extends AbstractProcessor
{
    public function processLogRecord(LogRecord $logRecord): LogRecord
    {
        try {
            $requestUrl = $this->getRequestUrl();
            if ($requestUrl === '') {
                return $logRecord;
            }

            $uri = (string)(new Uri($requestUrl));
            if ($uri !== '') {
                $logRecord->setMessage($logRecord->getMessage() . ' (URL: ' . $uri . ')');
            }
        } catch (\Throwable) {
            // Keep logging robust even if the current request cannot be normalized.
        }

        return $logRecord;
    }

    private function getRequestUrl(): string
    {
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if ($request instanceof ServerRequestInterface) {
            $normalizedParams = $request->getAttribute('normalizedParams');
            if ($normalizedParams instanceof NormalizedParams) {
                return $normalizedParams->getRequestUrl();
            }

            return NormalizedParams::createFromRequest($request)->getRequestUrl();
        }

        return NormalizedParams::createFromServerParams($_SERVER)->getRequestUrl();
    }
}
