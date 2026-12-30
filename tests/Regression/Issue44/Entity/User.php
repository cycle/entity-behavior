<?php

declare(strict_types=1);

namespace Cycle\ORM\Entity\Behavior\Tests\Regression\Issue44\Entity;

use Cycle\Annotated\Annotation\Column;
use Cycle\Annotated\Annotation\Entity;
use Cycle\ORM\Entity\Behavior\Event\Mapper\Command\OnCreate;
use Cycle\ORM\Entity\Behavior\EventListener;
use Cycle\ORM\Entity\Behavior\Hook;
use Cycle\ORM\Entity\Behavior\Listener\CreatedAt;
use Cycle\ORM\Entity\Behavior\Listener\UpdatedAt;

#[Entity(role: User::ROLE, table: 'user')]
#[Hook(callable: [User::class, 'fillLogin'], events: OnCreate::class)]
#[Hook(callable: [User::class, 'fillLabel'], events: OnCreate::class)]
#[EventListener(listener: CreatedAt::class, args: ['field' => 'createdAt'])]
#[EventListener(listener: UpdatedAt::class, args: ['field' => 'updatedAt'])]
class User
{
    public const ROLE = 'user';

    #[Column(type: 'bigPrimary')]
    public ?int $id = null;

    #[Column(type: 'string', nullable: true)]
    public ?string $login = null;

    #[Column(type: 'string', nullable: true)]
    public ?string $label = null;

    #[Column(type: 'datetime', name: 'created_at', nullable: true)]
    public ?\DateTimeImmutable $createdAt = null;

    #[Column(type: 'datetime', name: 'updated_at', nullable: true)]
    public ?\DateTimeImmutable $updatedAt = null;

    public static function fillLogin(OnCreate $event): void
    {
        $event->state->register('login', 'login from hook');
    }

    public static function fillLabel(OnCreate $event): void
    {
        $event->state->register('label', 'label from hook');
    }
}
