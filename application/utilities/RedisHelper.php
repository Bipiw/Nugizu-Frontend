<?php

class RedisHelper
{
    private static ?Redis $redis = null;
    private static ?bool $available = null;

    /* ---------------- CONNECTION ---------------- */

    private static function connect(): ?Redis
    {
        // Cache availability result (avoid repeated checks)
        if (self::$available === false) {
            return null;
        }

        // Extension check
        if (!extension_loaded('redis')) {
            self::$available = false;
            return null;
        }

        try {
            if (self::$redis === null) {
                $redis = new Redis();
                $redis->connect(CONF_REDIS_HOST, CONF_REDIS_PORT, 1.5);

                // Optional auth
                $redis->auth(CONF_REDIS_PASS);

                self::$redis = $redis;
                self::$available = true;
            }

            return self::$redis;
        } catch (Throwable $e) {
            self::$available = false;
            return null;
        }
    }

    /* ---------------- AVAILABILITY CHECK ---------------- */

    public static function isAvailable(): bool
    {
        return self::connect() !== null;
    }

    /* ---------------- BASIC CACHE ---------------- */

    public static function set(string $key, mixed $value, int $ttl = 0): bool
    {
        $redis = self::connect();
        if (!$redis) return false;

        return $ttl > 0
            ? $redis->set($key, serialize($value), ['ex' => $ttl])
            : $redis->set($key, serialize($value));
    }

    public static function get(string $key): mixed
    {
        $redis = self::connect();
        if (!$redis) return null;

        $value = $redis->get($key);
        return $value !== false ? unserialize($value) : null;
    }

    public static function delete(string $key): bool
    {
        $redis = self::connect();
        return $redis ? $redis->del($key) > 0 : false;
    }

    /* ---------------- LOCK ---------------- */

    public static function acquireLock(string $key, int $ttl): bool
    {
        $redis = self::connect();
        if (!$redis) return false;

        return $redis->set($key, uniqid('', true), ['nx', 'ex' => $ttl]);
    }

    public static function releaseLock(string $key): bool
    {
        return self::delete($key);
    }

    /* ---------------- COUNTER ---------------- */

    public static function increment(string $key, int $by = 1, int $ttl = 0): int
    {
        $redis = self::connect();
        if (!$redis) return 0;

        $value = $redis->incrBy($key, $by);

        if ($ttl > 0 && $redis->ttl($key) === -1) {
            $redis->expire($key, $ttl);
        }

        return $value;
    }
}
