<?php

namespace AxiomaDocs\PHPMD\Naming;

use PHPMD\AbstractNode;
use PHPMD\AbstractRule;
use PHPMD\Node\ClassNode;
use PHPMD\Node\MethodNode;
use PHPMD\Rule\MethodAware;


/**
 * When the class is concrete and ends with Controller, the method names have to end with Action.
 */
class ControllerMethodName extends AbstractRule implements MethodAware
{
    private $allowedMethodNames;
    private $crudActions;

    /**
     * @param AbstractNode|MethodNode $node
     */
    public function apply(AbstractNode $node)
    {
        if (!$this->isController($node->getParentType())) {
            return false;
        }

        $this->initialize();

        print_r($this->allowedMethodNames);
        print_r($this->crudActions);

        if (in_array($node->getImage(), $this->allowedMethodNames) === true) {
            return false;
        }

        if (!$node->isPublic()) {
            return false;
        }

        if ($this->isCrudController($node->getParentType())) {
            if (!in_array($node->getImage(), $this->crudActions)) {
                $this->addViolation($node, array($node->getImage()));
            }
        } else {
            if ('Action' !== substr($node->getImage(), -6, 6)) {
                $this->addViolation($node, array($node->getImage()));
            }
        }
    }

    private function initialize()
    {
        try {
            $delimiter = $this->getStringProperty('delimiter') ?: ',';
        } catch (\Exception $e) {
            $delimiter = ',';
        }

        $this->allowedMethodNames = [
            '__construct'
        ];

        try {
            $paramAllowedMethodNames = $this->getStringProperty('allowedMethodNames');
        } catch (\Exception $e) {
            $paramAllowedMethodNames = "";
        }

        $paramAllowedMethodNames = explode(
            $delimiter,
            $paramAllowedMethodNames
        );

        foreach ($paramAllowedMethodNames as $name) {
            if ($name && !in_array($name, $this->allowedMethodNames)) {
                $this->allowedMethodNames[] = $name;
            }
        }

        $this->crudActions = [
            'listAction',
            'viewAction',
            'deleteAction',
            'createAction',
            'updateAction',
            'createOrUpdateAction',
        ];

        try {
            $paramCrudActions = $this->getStringProperty('allowedCrudActions');
        } catch (\Exception $e) {
            $paramCrudActions = "";
        }
        $paramCrudActions = explode(
            $delimiter,
            $paramCrudActions
        );

        foreach ($paramCrudActions as $name) {
            if ($name && !in_array($name, $this->crudActions)) {
                $this->crudActions[] = $name;
            }
        }
    }

    /**
     * @param AbstractNode $node
     *
     * @return bool
     */
    private function isCrudController(AbstractNode $node)
    {
        if ($node instanceof ClassNode === false) {
            return false;
        }

        if ($node->isAbstract() === true) {
            return false;
        }

        if (substr($node->getImage(), -14, 14) === 'CrudController') {
            return true;
        }

        return false;
    }

    /**
     * @param AbstractNode $node
     *
     * @return bool
     */
    private function isController(AbstractNode $node)
    {
        if ($node instanceof ClassNode === false) {
            return false;
        }

        if ($node->isAbstract() === true) {
            return false;
        }

        if (substr($node->getImage(), -10, 10) === 'Controller') {
            return true;
        }

        return false;
    }
}