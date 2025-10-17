<?php

class Aluno {
    private $rm;

    public function __construct(string $rm) {
        $this->rm = $rm;
    }

    public function getRm(): string {
        return $this->rm;
    }
}
