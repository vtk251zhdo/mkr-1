<?php

interface NodeCommand
{
    public function execute(): void;
    public function undo(): void;
}

class AddChildCommand implements NodeCommand
{
    private LightElementNode $parent;
    private LightNode        $child;

    public function __construct(LightElementNode $parent, LightNode $child)
    {
        $this->parent = $parent;
        $this->child  = $child;
    }

    public function execute(): void
    {
        $this->parent->_rawAddChild($this->child);
    }

    public function undo(): void
    {
        $this->parent->_rawRemoveChild($this->child);
    }
}

class RemoveChildCommand implements NodeCommand
{
    private LightElementNode $parent;
    private LightNode        $child;

    public function __construct(LightElementNode $parent, LightNode $child)
    {
        $this->parent = $parent;
        $this->child  = $child;
    }

    public function execute(): void
    {
        $this->parent->_rawRemoveChild($this->child);
    }

    public function undo(): void
    {
        $this->parent->_rawAddChild($this->child);
    }
}

class CommandHistory
{
    private array $history = [];
    private int   $pointer = -1;

    public function execute(NodeCommand $cmd): void
    {
        if ($this->pointer < count($this->history) - 1) {
            $this->history = array_slice($this->history, 0, $this->pointer + 1);
        }

        $cmd->execute();
        $this->history[] = $cmd;
        $this->pointer++;
    }

    public function undo(): void
    {
        if ($this->pointer < 0) {
            return;
        }
        $this->history[$this->pointer]->undo();
        $this->pointer--;
    }

    public function redo(): void
    {
        if ($this->pointer >= count($this->history) - 1) {
            return;
        }
        $this->pointer++;
        $this->history[$this->pointer]->execute();
    }

    public function hasHistory(): bool { return $this->pointer >= 0; }
}
