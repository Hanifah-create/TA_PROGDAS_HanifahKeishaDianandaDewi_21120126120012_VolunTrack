<?php
/** Queue: antrean FIFO (yang masuk duluan keluar duluan) */
class Queue
{
    private array $items = [];

    public function enqueue($item): void { $this->items[] = $item; }
    public function dequeue()            { return array_shift($this->items); }
    public function isEmpty(): bool      { return count($this->items) === 0; }
    public function contains($item): bool { return in_array($item, $this->items, true); }
    public function remove($item): void
    {
        $this->items = array_values(array_diff($this->items, [$item]));
    }
    public function toArray(): array     { return $this->items; }
}

/** Stack: tumpukan LIFO (yang masuk terakhir keluar duluan) */
class Stack
{
    private array $items = [];

    public function push($item): void { $this->items[] = $item; }
    public function pop()             { return array_pop($this->items); }
    public function peek()            { return end($this->items) ?: null; }
    public function isEmpty(): bool   { return count($this->items) === 0; }
}
