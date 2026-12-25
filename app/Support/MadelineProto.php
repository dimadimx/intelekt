<?php

namespace App\Support;

use Amp\Future;
use danog\MadelineProto\API;
use danog\MadelineProto\Settings;
use danog\MadelineProto\Settings\AppInfo;
use Revolt\EventLoop;

/**
 * Synchronous bridge for MadelineProto 8's async API.
 */
class MadelineProto
{
    public const API_ID = 999552;
    public const API_HASH = 'f4693905c15b2868f6682e9df5a13cf9';

    /**
     * Construct an API instance and run the given callback inside the event loop.
     *
     * @param callable(API): mixed $callback
     */
    public static function run(string $session, bool $withAppInfo, callable $callback): mixed
    {
        return EventLoop::run(function () use ($session, $withAppInfo, $callback) {
            $settings = new Settings();

            if ($withAppInfo) {
                $settings->setAppInfo(
                    (new AppInfo())
                        ->setApiId(self::API_ID)
                        ->setApiHash(self::API_HASH)
                        ->setShowPrompt(false)
                );
            }

            $madeline = new API($session, $settings);
            $result = $callback($madeline);

            return $result instanceof Future ? $result->await() : $result;
        });
    }

    /**
     * Await a MadelineProto async call from inside an event loop.
     */
    public static function await(mixed $value): mixed
    {
        return $value instanceof Future ? $value->await() : $value;
    }
}
