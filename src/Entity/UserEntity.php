<?php

namespace App\Entity;

use App\Repository\UserEntityRepository;
use BcMath\Number;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as assert;

#[ORM\Entity(repositoryClass: UserEntityRepository::class)]
class UserEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Vous devez entrer un nom.")]
    private ?string $name = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Vous devez entrer un email.")]
    private ?string $email = null;

    #[Assert\NotBlank(message: "Vous devez entrer un âge.")]
    #[ORM\Column(type: Types::NUMBER)]
    private ?Number $age = null;

    #[ORM\Column(length: 25)]
    #[Assert\NotBlank(message: "Vous devez entrer un mot de passe.")]
    private ?string $password = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $signup_date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getAge(): ?Number
    {
        return $this->age;
    }

    public function setAge(Number $age): static
    {
        $this->age = $age;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getSignupDate(): ?\DateTime
    {
        return $this->signup_date;
    }

    public function setSignupDate(\DateTime $signup_date): static
    {
        $this->signup_date = $signup_date;

        return $this;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }
}
