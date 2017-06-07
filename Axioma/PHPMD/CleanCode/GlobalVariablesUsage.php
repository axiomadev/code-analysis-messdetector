<?php

namespace AxiomaDocs\PHPMD\CleanCode;

use PHPMD\AbstractNode;
use PHPMD\AbstractRule;
use PHPMD\Rule\ClassAware;

class GlobalVariablesUsage extends AbstractRule implements ClassAware
{
    public function apply(AbstractNode $node)
    {
        $globals = $node->findChildrenOfType('GlobalStatement');
        foreach ($globals as $global) {
            $this->addViolation(
                $global,
                array(
                    $node->getName()
                )
            );
        }


    }
}