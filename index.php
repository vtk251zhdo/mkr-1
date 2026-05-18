<?php

require_once __DIR__ . '/autoload.php';

echo "╔══════════════════════════════════════════════════╗\n";
echo "║        LightHTML — розширена версія (ЛР4)        ║\n";
echo "╚══════════════════════════════════════════════════╝\n\n";

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  [1] ШАБЛОННИЙ МЕТОД: хуки life-cycle\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$debugDiv = new DebugElementNode('div', 'block', false, ['wrapper']);
$debugBtn = new DebugElementNode('button', 'inline', false, ['btn']);
$debugBtn->applyStyles(['color' => 'red', 'font-size' => '14px']);

$debugDiv->addChild($debugBtn);

echo "Лог подій для <div>:\n";
$debugDiv->printLifecycleLog();
echo "\nЛог подій для <button>:\n";
$debugBtn->printLifecycleLog();

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  [2] КОМАНДА: undo / redo\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$list = new LightElementNode('ul', 'block', false, ['list']);
$li1  = new LightElementNode('li', 'block', false); $li1->addChild(new LightTextNode('Пункт 1'));
$li2  = new LightElementNode('li', 'block', false); $li2->addChild(new LightTextNode('Пункт 2'));
$li3  = new LightElementNode('li', 'block', false); $li3->addChild(new LightTextNode('Пункт 3'));

$list->addChild($li1);
$list->addChild($li2);
$list->addChild($li3);

echo "Після додавання трьох пунктів ({$list->getChildrenCount()} дочірніх):\n";
echo $list->outerHTML();

$list->undo(); 
echo "\nПісля undo (скасовано додавання Пункт 3, {$list->getChildrenCount()} дочірніх):\n";
echo $list->outerHTML();

$list->redo();
echo "\nПісля redo (повернено Пункт 3, {$list->getChildrenCount()} дочірніх):\n";
echo $list->outerHTML();

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  [3] СТЕЙТ: Normal → Hidden → Disabled → Normal\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$btn = new LightElementNode('button', 'inline', false, ['btn', 'primary']);
$btn->addChild(new LightTextNode('Натисни мене'));

echo "Normal:   " . $btn->outerHTML() . "\n";

$btn->hide();
echo "Hidden:   " . $btn->outerHTML() . "\n";

$btn->disable();
echo "Disabled: " . $btn->outerHTML() . "\n";

$btn->normalize();
echo "Normal:   " . $btn->outerHTML() . "\n";

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  [4] ІТЕРАТОР: DFS і BFS\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$article = new LightElementNode('article', 'block', false);

$h2 = new LightElementNode('h2', 'block', false);
$h2->addChild(new LightTextNode('Заголовок'));
$article->addChild($h2);

$section = new LightElementNode('section', 'block', false);
$p1 = new LightElementNode('p', 'block', false); $p1->addChild(new LightTextNode('Абзац 1'));
$p2 = new LightElementNode('p', 'block', false); $p2->addChild(new LightTextNode('Абзац 2'));
$section->addChild($p1);
$section->addChild($p2);
$article->addChild($section);

echo "Обхід DFS (глибина):\n";
$dfs = $article->iteratorDFS();
while ($dfs->hasNext()) {
    $node = $dfs->next();
    $label = $node instanceof LightElementNode
        ? "<{$node->getTagName()}>"
        : '"' . mb_substr($node->outerHTML(), 0, 20) . '"';
    echo "  → {$label}\n";
}

echo "\nОбхід BFS (ширина):\n";
$bfs = $article->iteratorBFS();
while ($bfs->hasNext()) {
    $node = $bfs->next();
    $label = $node instanceof LightElementNode
        ? "<{$node->getTagName()}>"
        : '"' . mb_substr($node->outerHTML(), 0, 20) . '"';
    echo "  → {$label}\n";
}

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  [5] ВІДВІДУВАЧ: StatisticsVisitor + LoggerVisitor\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$stats = new StatisticsVisitor();
$article->accept($stats);
echo $stats->report() . "\n";

$logger = new LoggerVisitor();
$article->accept($logger);
echo "\nДерево вузлів:\n" . $logger->getLog();

echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  Фінальний outerHTML дерева <article>:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo $article->outerHTML();
