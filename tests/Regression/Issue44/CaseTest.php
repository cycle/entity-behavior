<?php

declare(strict_types=1);

namespace Cycle\ORM\Entity\Behavior\Tests\Regression\Issue44;

use Cycle\ORM\Entity\Behavior\EventDrivenCommandGenerator;
use Cycle\ORM\Entity\Behavior\EventListener;
use Cycle\ORM\Entity\Behavior\Hook;
use Cycle\ORM\Schema;
use Cycle\ORM\Select;
use Cycle\Testing\Container\SimpleContainer;
use Cycle\Testing\ORM\OrmFactory;
use Cycle\Testing\ORM\OrmTestCase;
use Cycle\Testing\ORM\Schema\SchemaCompiler;
use Testo\Assert;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

/**
 * Several `#[Hook]` and `#[EventListener]` attributes on one entity.
 */
#[Test]
final class CaseTest extends OrmTestCase
{
    #[BeforeTest]
    public function prepare(): void
    {
        $schema = new Schema(SchemaCompiler::compile($this->dbal, [Entity\User::class]));
        $generator = new EventDrivenCommandGenerator($schema, new SimpleContainer());
        $this->orm = (new OrmFactory($generator))($this->dbal, $schema);
    }

    public function nativeReflectionInstantiatesRepeatedHooks(): void
    {
        $attributes = (new \ReflectionClass(Entity\User::class))->getAttributes(Hook::class);

        Assert::count($attributes, 2);
        foreach ($attributes as $attribute) {
            Assert::instanceOf($attribute->newInstance(), Hook::class);
        }
    }

    public function nativeReflectionInstantiatesRepeatedEventListeners(): void
    {
        $attributes = (new \ReflectionClass(Entity\User::class))->getAttributes(EventListener::class);

        Assert::count($attributes, 2);
        foreach ($attributes as $attribute) {
            Assert::instanceOf($attribute->newInstance(), EventListener::class);
        }
    }

    public function everyRepeatedAttributeIsApplied(): void
    {
        $this->save(new Entity\User());
        $this->orm->getHeap()->clean();

        $user = (new Select($this->orm, Entity\User::class))->fetchOne();

        \assert($user instanceof Entity\User);
        Assert::same($user->login, 'login from hook');
        Assert::same($user->label, 'label from hook');
        Assert::notNull($user->createdAt);
        Assert::notNull($user->updatedAt);
    }
}
