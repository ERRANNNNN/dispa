<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\OrganizationStatus;
use App\Repository\OrganizationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrganizationRepository::class)]
#[ORM\Table(name: 'organization')]
#[ORM\HasLifecycleCallbacks]
class Organization
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * ИНН — 10 знаков для юрлица, 12 для ИП.
     */
    #[ORM\Column(length: 12, unique: true)]
    private string $inn;

    /**
     * ОГРН/ОГРНИП — 13 или 15 знаков.
     */
    #[ORM\Column(length: 15, nullable: true)]
    private ?string $ogrn = null;

    /**
     * Короткое имя с ОПФ, напр. ООО "АК ТЕХ".
     */
    #[ORM\Column(length: 255)]
    private string $name;

    /**
     * Полное наименование.
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $fullName = null;

    /**
     * Короткая форма ОПФ: ООО, ИП, АО, ПАО и т.п.
     */
    #[ORM\Column(length: 20)]
    private string $type;

    /**
     * Полная форма ОПФ (data.opf.full).
     */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $typeFull = null;

    #[ORM\ManyToOne(targetEntity: Okved::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Okved $mainOkved;

    /**
     * Статус компании.
     */
    #[ORM\Column(type: Types::STRING, length: 32, enumType: OrganizationStatus::class)]
    private OrganizationStatus $status = OrganizationStatus::Active;

    /**
     * Дата регистрации компании.
     */
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $registrationDate;

    /**
     * Дата актуальности сведений в источнике DaData.
     */
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $actualityDate;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    #[ORM\PreUpdate]
    public function touch(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInn(): string
    {
        return $this->inn;
    }

    public function setInn(string $inn): self
    {
        $this->inn = $inn;

        return $this;
    }

    public function getOgrn(): ?string
    {
        return $this->ogrn;
    }

    public function setOgrn(?string $ogrn): self
    {
        $this->ogrn = $ogrn;

        return $this;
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

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): self
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getTypeFull(): ?string
    {
        return $this->typeFull;
    }

    public function setTypeFull(?string $typeFull): self
    {
        $this->typeFull = $typeFull;

        return $this;
    }

    public function getMainOkved(): ?Okved
    {
        return $this->mainOkved;
    }

    public function setMainOkved(?Okved $mainOkved): self
    {
        $this->mainOkved = $mainOkved;

        return $this;
    }

    public function getStatus(): OrganizationStatus
    {
        return $this->status;
    }

    public function setStatus(OrganizationStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    public function getRegistrationDate(): \DateTimeImmutable
    {
        return $this->registrationDate;
    }

    public function setRegistrationDate(\DateTimeImmutable $registrationDate): self
    {
        $this->registrationDate = $registrationDate;

        return $this;
    }

    public function getActualityDate(): \DateTimeImmutable
    {
        return $this->actualityDate;
    }

    public function setActualityDate(\DateTimeImmutable $actualityDate): self
    {
        $this->actualityDate = $actualityDate;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
