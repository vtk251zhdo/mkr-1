<?php

interface NodeIterator
{
    public function hasNext(): bool;
    public function next(): LightNode;
    public function current(): ?LightNode;
    public function reset(): void;
}

class DFSIterator implements NodeIterator
{
    private array $nodes = [];
    private int   $index = 0;

    public function __construct(LightNode $root)
    {
        $this->collectDFS($root);
    }

    private function collectDFS(LightNode $node): void
    {
        $this->nodes[] = $node;
        if ($node instanceof LightElementNode) {
            foreach ($node->getChildren() as $child) {
                $this->collectDFS($child);
            }
        }
    }

    public function hasNext(): bool   { return $this->index < count($this->nodes); }
    public function next(): LightNode { return $this->nodes[$this->index++]; }
    public function current(): ?LightNode
    {
        return $this->nodes[$this->index] ?? null;
    }
    public function reset(): void { $this->index = 0; }
    public function count(): int  { return count($this->nodes); }
}

class BFSIterator implements NodeIterator
{
    private array $nodes = [];
    private int   $index = 0;

    public function __construct(LightNode $root)
    {
        $this->collectBFS($root);
    }

    private function collectBFS(LightNode $root): void
    {
        $queue = [$root];

        while (!empty($queue)) {
            $node = array_shift($queue);
            $this->nodes[] = $node;

            if ($node instanceof LightElementNode) {
                foreach ($node->getChildren() as $child) {
                    $queue[] = $child;
                }
            }
        }
    }

    public function hasNext(): bool   { return $this->index < count($this->nodes); }
    public function next(): LightNode { return $this->nodes[$this->index++]; }
    public function current(): ?LightNode
    {
        return $this->nodes[$this->index] ?? null;
    }
    public function reset(): void { $this->index = 0; }
    public function count(): int  { return count($this->nodes); }
}
