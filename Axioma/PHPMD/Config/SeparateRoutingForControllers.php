<?php

namespace AxiomaDocs\PHPMD\Config;

use PHPMD\AbstractNode;
use PHPMD\AbstractRule;
use PHPMD\Node\MethodNode;
use PHPMD\Rule\ClassAware;


/**
 * When the class is concrete and ends with Controller, the method names have to end with Action.
 */
class SeparateRoutingForControllers extends AbstractRule implements ClassAware
{
    /**
     * @param AbstractNode|MethodNode $node
     */
    public function apply(AbstractNode $node)
    {
        if (substr($node->getImage(), -10, 10) === 'Controller') {

            echo PHP_EOL . $node->getFullQualifiedName() . PHP_EOL;
            try {
                $pathToSource = $this->getStringProperty('pathToSource');
            } catch (\Exception $e) {
                $pathToSource = 'src/';
            }

            $fullQualifiedName = explode('\\', $node->getFullQualifiedName());
            if (count($fullQualifiedName) > 1) {
                $routingFileForNode = $pathToSource . $fullQualifiedName[0] .'/Resources/config/routing/';
                $indexController = array_search('Controller', $fullQualifiedName);
                if ($indexController !== false) {
                    for ($i = $indexController + 1; $i < count($fullQualifiedName) - 1; $i++) {
                        $routingFileForNode .= $fullQualifiedName[$i] . '/';
                    }
                }

                $fileName = str_replace('Controller', '', $fullQualifiedName[count($fullQualifiedName) - 1]);
                $fileName = strtolower(preg_replace('/([^A-Z])([A-Z])/', "$1_$2", $fileName));
                $routingFileForNode .= $fileName;
                if (!file_exists($routingFileForNode)) {
                    $this->addViolation($node, array($node->getImage(), $routingFileForNode));
                }
            }
        }
    }
}