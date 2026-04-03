<?php

namespace App\Entity;

use App\Repository\GameEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as assert;

#[ORM\Entity(repositoryClass: GameEntityRepository::class)]
class GameEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Veuillez entrer le nom du jeu.")]
    private ?string $name = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: "Veuillez entrer une date de sortie.")]
    private ?\DateTime $releaseDate = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez choisir au moins une plateforme.")]
    private array $platforms = [];

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez choisir au moins un genre.")]
    private array $genres = [];

    #[ORM\Column]
    private ?float $averageRating = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez importer une image de jaquette.")]
    private ?string $boxArt = null;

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

    public function getReleaseDate(): ?\DateTime
    {
        return $this->releaseDate;
    }

    public function setReleaseDate(?\DateTime $release_date): static
    {
        $this->releaseDate = $release_date;

        return $this;
    }

    public function getGenres(): array
    {
        return $this->genres;
    }

    public function setGenres(array $genres): static
    {
        $this->genres = $genres;

        return $this;
    }

    public function getAverageRating(): ?float
    {
        return $this->averageRating;
    }

    public function setAverageRating(float $average_rating): static
    {
        $this->averageRating = $average_rating;

        return $this;
    }

    public function getBoxArt()
    {
        return $this->boxArt;
    }

    public function setBoxArt($boxArt)
    {
        $this->boxArt = $boxArt;

        return $this;
    }

    public function getPlatforms()
    {
        return $this->platforms;
    }

    public function setPlatforms($platforms)
    {
        $this->platforms = $platforms;

        return $this;
    }
}
