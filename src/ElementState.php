<?php

interface ElementState
{
    public function renderOuter(
        string $tagName,
        string $displayType,
        bool   $isSelfClosing,
        array  $cssClasses,
        array  $children
    ): string;

    public function renderInner(array $children): string;

    public function getName(): string;
}

class NormalState implements ElementState
{
    public function getName(): string { return 'normal'; }

    public function renderInner(array $children): string
    {
        $html = '';
        foreach ($children as $child) {
            $html .= $child->outerHTML();
        }
        return $html;
    }

    public function renderOuter(
        string $tagName,
        string $displayType,
        bool   $isSelfClosing,
        array  $cssClasses,
        array  $children
    ): string {
        $classStr = !empty($cssClasses)
            ? ' class="' . implode(' ', $cssClasses) . '"'
            : '';

        $html = "<{$tagName}{$classStr}";

        if ($isSelfClosing) {
            return $html . ' />';
        }

        $inner = '';
        foreach ($children as $child) {
            $inner .= $child->outerHTML();
        }

        $html .= '>' . $inner . "</{$tagName}>";
        return ($displayType === 'block') ? $html . "\n" : $html;
    }
}

class HiddenState implements ElementState
{
    public function getName(): string { return 'hidden'; }

    public function renderInner(array $children): string { return ''; }

    public function renderOuter(
        string $tagName,
        string $displayType,
        bool   $isSelfClosing,
        array  $cssClasses,
        array  $children
    ): string {
        $classStr = !empty($cssClasses)
            ? ' class="' . implode(' ', $cssClasses) . '"'
            : '';
        return "<{$tagName}{$classStr} style=\"display:none\"></{$tagName}>\n";
    }
}

class DisabledState implements ElementState
{
    public function getName(): string { return 'disabled'; }

    public function renderInner(array $children): string
    {
        $html = '';
        foreach ($children as $child) {
            $html .= $child->outerHTML();
        }
        return $html;
    }

    public function renderOuter(
        string $tagName,
        string $displayType,
        bool   $isSelfClosing,
        array  $cssClasses,
        array  $children
    ): string {
        $classStr = !empty($cssClasses)
            ? ' class="' . implode(' ', $cssClasses) . '"'
            : '';

        $html = "<{$tagName}{$classStr} disabled";

        if ($isSelfClosing) {
            return $html . ' />';
        }

        $inner = '';
        foreach ($children as $child) {
            $inner .= $child->outerHTML();
        }

        $html .= '>' . $inner . "</{$tagName}>";
        return ($displayType === 'block') ? $html . "\n" : $html;
    }
}
