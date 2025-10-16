<?php declare(strict_types=1);

namespace SecureEnvPHP;

use Symfony\Component\Dotenv\Dotenv;

class SecureEnvPHP
{
    private Dotenv $dotenv;

    public function parse(string $path = Constants::ENV_ENC, string $secret = '', string $algo = Constants::ALGO): void
    {
        if ($decrypted = (new Crypto())->decrypt($path, $secret, $algo)) {
            $parsed = $this->dotenvInstance()->parse($decrypted, basename($path)) ?? [];
            foreach ($parsed as $key => $value) {
                if (isset($parsed[$key]) && !empty($parsed[$key])) {
                    putenv($key . '=' . $value);
                }
            }
        }
    }

    private function dotenvInstance()
    {
        return $this->dotenv ??= new Dotenv();
    }
}
