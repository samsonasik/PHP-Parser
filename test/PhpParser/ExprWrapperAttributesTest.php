<?php declare(strict_types=1);

namespace PhpParser;

class ExprWrapperAttributesTest extends \PHPUnit\Framework\TestCase {
    /** @dataProvider provideVersions */
    public function testWrapperAttributes(string $version): void {
        $parser = (new ParserFactory())->createForVersion(PhpVersion::fromString($version));
        $stmts = $parser->parse(<<<'CODE'
<?php
f($x, ($x), "text", 0x10, [], /* comment */ $x);
[$x, ($x), "text", 0x10, [], /* comment */ $x];
CODE
        );

        foreach ([$stmts[0]->expr->args, $stmts[1]->expr->items] as $nodes) {
            $this->assertSame($nodes[0]->value->getAttributes(), $nodes[0]->getAttributes());
            $nodes[0]->setAttribute('startLine', 99);
            $this->assertNotSame(99, $nodes[0]->value->getStartLine());

            $this->assertSame($nodes[1]->value->getStartTokenPos() - 1, $nodes[1]->getStartTokenPos());
            $this->assertSame($nodes[1]->value->getEndTokenPos() + 1, $nodes[1]->getEndTokenPos());
            foreach ([$nodes[2], $nodes[3], $nodes[4]] as $node) {
                $this->assertTrue($node->value->hasAttribute('kind'));
                $this->assertFalse($node->hasAttribute('kind'));
                $this->assertFalse($node->hasAttribute('rawValue'));
            }

            $this->assertSame('/* comment */', $nodes[5]->getComments()[0]->getText());
            $this->assertSame([], $nodes[5]->value->getComments());
        }
    }

    public static function provideVersions(): array {
        return [['7.4'], ['8.5']];
    }
}
