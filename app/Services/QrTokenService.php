<?php

namespace App\Services;

class QrTokenService
{
    private const INTERVAL = 30;

    public function currentToken(): string
    {
        return $this->tokenForSlot($this->currentSlot());
    }

    public function isValid(string $token): bool
    {
        $slot = $this->currentSlot();

        return in_array($token, [
            $this->tokenForSlot($slot),
            $this->tokenForSlot($slot - 1), // toleransi clock drift 1 slot
        ], true);
    }

    public function secondsRemaining(): int
    {
        return self::INTERVAL - (time() % self::INTERVAL);
    }

    private function currentSlot(): int
    {
        return (int) floor(time() / self::INTERVAL);
    }

    private function tokenForSlot(int $slot): string
    {
        return substr(hash('sha256', config('app.key') . $slot), 0, 16);
    }
}
