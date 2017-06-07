<?php

namespace AxiomaDocs\PHPMD\CleanCode;

use PHPMD\AbstractNode;
use PHPMD\AbstractRule;
use PHPMD\Rule\ClassAware;

class ExceptionsThrowingUsage extends AbstractRule implements ClassAware
{
    public function apply(AbstractNode $node)
    {
        if (substr($node->getName(), -1 * strlen('Exception')) === 'Exception') {
            return false;
        }

        $throwException = $node->findChildrenOfType('ThrowStatement');
        if (!$throwException) {
            $this->addViolation($node, [$node->getType(), $node->getName()]);
        }
    }
}