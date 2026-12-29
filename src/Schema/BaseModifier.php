<?php

declare(strict_types=1);

namespace Cycle\ORM\Entity\Behavior\Schema;

use Cycle\ORM\Entity\Behavior\Dispatcher\ListenerProvider;
use Cycle\ORM\SchemaInterface;
use Cycle\Schema\Registry;
use Cycle\Schema\SchemaModifierInterface;

abstract class BaseModifier implements SchemaModifierInterface
{
    /** @psalm-suppress PropertyNotSetInConstructor cycle/schema-builder sets the role through withRole() */
    protected string $role;

    #[\Override]
    public function compute(Registry $registry): void {}

    #[\Override]
    public function render(Registry $registry): void {}

    #[\Override]
    final public function withRole(string $role): static
    {
        $clone = clone $this;
        $clone->role = $role;
        return $clone;
    }

    #[\Override]
    final public function modifySchema(array &$schema): void
    {
        // todo: compare with default constructor values
        $args = $this->getListenerArgs();
        if ($args === []) {
            $schema[SchemaInterface::LISTENERS][] = $this->getListenerClass();
            return;
        }
        $schema[SchemaInterface::LISTENERS][] = [
            ListenerProvider::DEFINITION_CLASS => $this->getListenerClass(),
            ListenerProvider::DEFINITION_ARGS => $args,
        ];
    }

    /**
     * @return class-string
     */
    abstract protected function getListenerClass(): string;

    /**
     * @return array<string, mixed>
     */
    abstract protected function getListenerArgs(): array;
}
