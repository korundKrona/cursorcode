<?php

declare(strict_types=1);

namespace Application\Company\Domain\DTO;

use Application\User\Domain\Enum\UserRole;

final class UserDto
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly ?string $middleName,
        public readonly UserRole $role,
        public readonly ?int $clientId,
        public readonly ?int $legalIdentityId,
        public readonly ?string $phone,
        public readonly string $email,
        public readonly string $password,
        public readonly \DateTimeImmutable $createdAt,
        public readonly ?\DateTimeImmutable $deletedAt,
    ) {}

    public static function create(
        ?int $id,
        string $firstName,
        string $lastName,
        ?string $middleName,
        UserRole $role,
        ?int $clientId,
        ?int $legalIdentityId,
        ?string $phone,
        string $email,
        string $password,
        \DateTimeImmutable $createdAt,
        ?\DateTimeImmutable $deletedAt = null,
    ): self {
        return new self(
            id: $id,
            firstName: $firstName,
            lastName: $lastName,
            middleName: $middleName,
            role: $role,
            clientId: $clientId,
            legalIdentityId: $legalIdentityId,
            phone: $phone,
            email: $email,
            password: $password,
            createdAt: $createdAt,
            deletedAt: $deletedAt,
        );
    }

    public function with(
        ?int $id = null,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $middleName = null,
        ?UserRole $role = null,
        ?int $clientId = null,
        ?int $legalIdentityId = null,
        ?string $phone = null,
        ?string $email = null,
        ?string $password = null,
        ?\DateTimeImmutable $createdAt = null,
        ?\DateTimeImmutable $deletedAt = null,
    ): self {
        return new self(
            id: $id ?? $this->id,
            firstName: $firstName ?? $this->firstName,
            lastName: $lastName ?? $this->lastName,
            middleName: $middleName !== null ? $middleName : $this->middleName,
            role: $role ?? $this->role,
            clientId: $clientId !== null ? $clientId : $this->clientId,
            legalIdentityId: $legalIdentityId !== null ? $legalIdentityId : $this->legalIdentityId,
            phone: $phone !== null ? $phone : $this->phone,
            email: $email ?? $this->email,
            password: $password ?? $this->password,
            createdAt: $createdAt ?? $this->createdAt,
            deletedAt: $deletedAt !== null ? $deletedAt : $this->deletedAt,
        );
    }

    public function withFirstName(string $firstName): self
    {
        return $this->with(firstName: $firstName);
    }

    public function withLastName(string $lastName): self
    {
        return $this->with(lastName: $lastName);
    }

    public function withMiddleName(?string $middleName): self
    {
        return $this->with(middleName: $middleName);
    }

    public function withRole(UserRole $role): self
    {
        return $this->with(role: $role);
    }

    public function withClientId(?int $clientId): self
    {
        return $this->with(clientId: $clientId);
    }

    public function withLegalIdentityId(?int $legalIdentityId): self
    {
        return $this->with(legalIdentityId: $legalIdentityId);
    }

    public function withPhone(?string $phone): self
    {
        return $this->with(phone: $phone);
    }

    public function withEmail(string $email): self
    {
        return $this->with(email: $email);
    }

    public function withPassword(string $password): self
    {
        return $this->with(password: $password);
    }

    public function withDeletedNow(): self
    {
        return $this->with(deletedAt: new \DateTimeImmutable());
    }

    public function withoutDeleted(): self
    {
        return $this->with(deletedAt: null);
    }

    public function getFullName(): string
    {
        $names = [$this->firstName];

        if ($this->middleName !== null && $this->middleName !== '') {
            $names[] = $this->middleName;
        }

        $names[] = $this->lastName;

        return implode(' ', $names);
    }

    public function getShortName(): string
    {
        return $this->lastName . ' ' . $this->firstName;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }
}
