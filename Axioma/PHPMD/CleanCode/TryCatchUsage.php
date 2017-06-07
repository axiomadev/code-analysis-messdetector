<?php

namespace AxiomaDocs\PHPMD\CleanCode;

use PHPMD\AbstractNode;
use PHPMD\AbstractRule;
use PHPMD\Rule\ClassAware;

class TryCatchUsage extends AbstractRule implements ClassAware
{
    public function apply(AbstractNode $node)
    {
        if (substr($node->getName(), -1 * strlen('Exception')) === 'Exception') {
            return false;
        }

        $tryCatch = $node->findChildrenOfType('TryStatement');
        if (!$tryCatch) {
            $this->addViolation($node, [$node->getType(), $node->getName()]);
        }
    }
}