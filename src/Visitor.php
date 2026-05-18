<?php

interface NodeVisitor
{
    public function visitNode(LightNode $node): void;
    public function visitElementNode(LightElementNode $node): void;
    public function visitTextNode(LightTextNode $node): void;
}

class StatisticsVisitor implements NodeVisitor
{
    private int $elementCount = 0;
    private int $textCount    = 0;
    private int $totalCount   = 0;

    private array $tagCounts = [];

    public function visitNode(LightNode $node): void
    {
        $this->totalCount++;
    }

    public function visitElementNode(LightElementNode $node): void
    {
        $this->elementCount++;
        $this->totalCount++;
        $tag                   = $node->getTagName();
        $this->tagCounts[$tag] = ($this->tagCounts[$tag] ?? 0) + 1;
    }

    public function visitTextNode(LightTextNode $node): void
    {
        $this->textCount++;
        $this->totalCount++;
    }

    public function getElementCount(): int
    {return $this->elementCount;}
    public function getTextCount(): int
    {return $this->textCount;}
    public function getTotalCount(): int
    {return $this->totalCount;}
    public function getTagCounts(): array
    {return $this->tagCounts;}

    public function report(): string
    {
        $lines   = ["=== Статистика дерева ==="];
        $lines[] = "Елементів (теги): {$this->elementCount}";
        $lines[] = "Текстових вузлів: {$this->textCount}";
        $lines[] = "Усього вузлів   : {$this->totalCount}";
        $lines[] = "--- Розподіл по тегах ---";
        foreach ($this->tagCounts as $tag => $cnt) {
            $lines[] = "  <{$tag}>: {$cnt}";
        }
        return implode("\n", $lines);
    }
}

class HtmlRendererVisitor implements NodeVisitor
{
    private string $html = '';

    public function visitNode(LightNode $node): void
    {}

    public function visitElementNode(LightElementNode $node): void
    {
        if (empty($this->html)) {
            $this->html = $node->outerHTML();
        }
    }

    public function visitTextNode(LightTextNode $node): void
    {}

    public function getHtml(): string
    {return $this->html;}
}

class LoggerVisitor implements NodeVisitor
{
    private int $depth  = 0;
    private string $log = '';

    public function visitNode(LightNode $node): void
    {}

    public function visitElementNode(LightElementNode $node): void
    {
        $indent     = str_repeat('  ', $this->depth);
        $stateName  = method_exists($node, 'getState') ? $node->getState()->getName() : 'normal';
        $this->log .= "{$indent}<{$node->getTagName()}> [{$stateName}]\n";
        $this->depth++;
    }

    public function visitTextNode(LightTextNode $node): void
    {
        $indent     = str_repeat('  ', $this->depth);
        $preview    = mb_substr($node->outerHTML(), 0, 30);
        $this->log .= "{$indent}[text] \"{$preview}\"\n";
    }

    public function getLog(): string
    {return $this->log;}

    public function reset(): void
    {$this->depth = 0;
        $this->log                              = '';}
}
