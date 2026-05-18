<?php

class LightTextNode extends LightNode
{
    private string $text;

    public function __construct(string $text)
    {
        $this->text = $text;
        $this->onCreated();
        $this->onTextRendered($text);
    }

    public function innerHTML(): string
    {
        return $this->text;
    }

    public function outerHTML(): string
    {
        return $this->text;
    }

    public function accept(NodeVisitor $visitor): void
    {
        $visitor->visitTextNode($this);
    }
}
