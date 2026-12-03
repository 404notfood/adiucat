<?php

namespace App\ValueObjects;

class GameResult
{
    private $level;
    private $step;
    private $mark;
    private $total;
    private $message;
    private $passed;
    private $returnUrl;

    public function __construct(
        int $level,
        int $step,
        int $mark,
        int $total,
        string $message,
        bool $passed,
        string $returnUrl
    ) {
        $this->level = $level;
        $this->step = $step;
        $this->mark = $mark;
        $this->total = $total;
        $this->message = $message;
        $this->passed = $passed;
        $this->returnUrl = $returnUrl;
    }

    public function level(): int
    {
        return $this->level;
    }

    public function step(): int
    {
        return $this->step;
    }

    public function mark(): int
    {
        return $this->mark;
    }

    public function total(): int
    {
        return $this->total;
    }

    public function message(): string
    {
        return $this->message;
    }

    public function passed(): bool
    {
        return $this->passed;
    }

    public function returnUrl(): string
    {
        return $this->returnUrl;
    }
}
