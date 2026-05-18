<?php

class LightElementNode extends LightNode
{
    private string $tagName;
    private string $displayType;
    private bool   $isSelfClosing;
    private array  $cssClasses = [];
    private array  $children   = [];

    private ElementState $state;

    private CommandHistory $history;

    public function __construct(
        string $tagName,
        string $displayType,
        bool   $isSelfClosing,
        array  $cssClasses = []
    ) {
        $this->tagName       = $tagName;
        $this->displayType   = $displayType;
        $this->isSelfClosing = $isSelfClosing;
        $this->cssClasses    = $cssClasses;
        $this->state         = new NormalState();
        $this->history       = new CommandHistory();

        $this->onCreated();

        if (!empty($cssClasses)) {
            $this->onClassListApplied($cssClasses);
        }
    }
    public function getTagName(): string  { return $this->tagName; }
    public function getChildren(): array  { return $this->children; }

    public function addChild(LightNode $node): void
    {
        $cmd = new AddChildCommand($this, $node);
        $this->history->execute($cmd);
        $node->onInserted($this);
    }
    public function removeChild(LightNode $node): void
    {
        $cmd = new RemoveChildCommand($this, $node);
        $this->history->execute($cmd);
    }

    public function undo(): void
    {
        $this->history->undo();
    }

    public function redo(): void
    {
        $this->history->redo();
    }

    public function _rawAddChild(LightNode $node): void    { $this->children[] = $node; }
    public function _rawRemoveChild(LightNode $node): void
    {
        $this->children = array_values(
            array_filter($this->children, fn($c) => $c !== $node)
        );
        $node->onRemoved($this);
    }


    public function setState(ElementState $state): void
    {
        $this->state = $state;
    }

    public function hide(): void   { $this->setState(new HiddenState()); }
    public function disable(): void { $this->setState(new DisabledState()); }
    public function normalize(): void { $this->setState(new NormalState()); }

    public function applyStyles(array $styles): void
    {
        $this->onStylesApplied($styles);
    }
    public function getChildrenCount(): int { return count($this->children); }

    public function innerHTML(): string
    {
        return $this->state->renderInner($this->children);
    }

    public function outerHTML(): string
    {
        return $this->state->renderOuter(
            $this->tagName,
            $this->displayType,
            $this->isSelfClosing,
            $this->cssClasses,
            $this->children
        );
    }
    public function iteratorDFS(): DFSIterator
    {
        return new DFSIterator($this);
    }

    public function iteratorBFS(): BFSIterator
    {
        return new BFSIterator($this);
    }

    public function accept(NodeVisitor $visitor): void
    {
        $visitor->visitElementNode($this);
        foreach ($this->children as $child) {
            $child->accept($visitor);
        }
    }

    protected function onCreated(): void
    {
    }

    protected function onInserted(LightNode $parent): void {}
    protected function onRemoved(LightNode $parent): void {}

    protected function onStylesApplied(array $styles): void {}

    protected function onClassListApplied(array $classes): void {}

    protected function onTextRendered(string $text): void {}
}
