<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\OkvedRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OkvedRepository::class)]
#[ORM\Table(name: 'okved')]
#[ORM\UniqueConstraint(name: 'uniq_okved_code', columns: ['code'])]
class Okved
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 16)]
    private string $code;

    #[ORM\Column(length: 500)]
    private string $name;

    public function __construct(string $code, string $name)
    {
        $this->code = $code;
        $this->name = $name;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }
}
