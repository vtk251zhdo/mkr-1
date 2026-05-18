<?php

class DebugElementNode extends LightElementNode
{
    private array $lifecycleLog = [];

    protected function onCreated(): void
    {
        $this->lifecycleLog[] = "[HOOK] onCreated: <{$this->getTagName()}>";
    }

    protected function onInserted(LightNode $parent): void
    {
        $parentTag = $parent instanceof LightElementNode
            ? $parent->getTagName()
            : 'unknown';
        $this->lifecycleLog[] = "[HOOK] onInserted: <{$this->getTagName()}> → <{$parentTag}>";
    }

    protected function onRemoved(LightNode $parent): void
    {
        $parentTag = $parent instanceof LightElementNode
            ? $parent->getTagName()
            : 'unknown';
        $this->lifecycleLog[] = "[HOOK] onRemoved: <{$this->getTagName()}> ← <{$parentTag}>";
    }

    protected function onStylesApplied(array $styles): void
    {
        $styleStr = implode('; ', array_map(
            fn($k, $v) => "{$k}:{$v}",
            array_keys($styles),
            $styles
        ));
        $this->lifecycleLog[] = "[HOOK] onStylesApplied: [{$styleStr}]";
    }

    protected function onClassListApplied(array $classes): void
    {
        $this->lifecycleLog[] = "[HOOK] onClassListApplied: [" . implode(', ', $classes) . "]";
    }

    protected function onTextRendered(string $text): void
    {
        $this->lifecycleLog[] = "[HOOK] onTextRendered: \"{$text}\"";
    }

    public function getLifecycleLog(): array  { return $this->lifecycleLog; }
    public function printLifecycleLog(): void
    {
        foreach ($this->lifecycleLog as $entry) {
            echo $entry . "\n";
        }
    }
}
