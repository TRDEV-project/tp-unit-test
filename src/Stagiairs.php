<?php
namespace App;

class Stagiairs {
    private array $list = [];

    public function addStagiaire(string $name): void {
        $this->list[] = $name;
    }

    public function getStagiaires(): array {
        return $this->list;
    }

    public function countStagiaires(): int {
        return count($this->list);
    }
}