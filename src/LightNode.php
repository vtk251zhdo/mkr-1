<?php

abstract class LightNode
{
    abstract public function outerHTML(): string;
    abstract public function innerHTML(): string;

    protected function onCreated(): void {}
    protected function onInserted(LightNode $parent): void {}
    protected function onRemoved(LightNode $parent): void {}
    protected function onStylesApplied(array $styles): void {}
    protected function onClassListApplied(array $classes): void {}
    protected function onTextRendered(string $text): void {}

    public function accept(NodeVisitor $visitor): void
    {
        $visitor->visitNode($this);
    }
}
