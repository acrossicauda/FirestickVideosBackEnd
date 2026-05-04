<?php

namespace App\Entity;

use App\Repository\TitleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TitleRepository::class)]
#[ORM\Table(name: 'title')]
class Title
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    private string $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(type: 'string', length: 255)]
    private string $cover;

    #[ORM\Column(type: 'string', length: 255)]
    private string $hero;

    #[ORM\Column(name: 'release_date', type: 'date')]
    private \DateTimeInterface $releaseDate;

    #[ORM\Column(type: 'boolean')]
    private bool $active;

    #[ORM\Column(type: 'string', length: 50)]
    private string $type;

    #[ORM\ManyToMany(targetEntity: Category::class, inversedBy: 'titles')]
    #[ORM\JoinTable(name: 'title_category',
        joinColumns: [new ORM\JoinColumn(name: 'title_id', referencedColumnName: 'id')],
        inverseJoinColumns: [new ORM\JoinColumn(name: 'category_slug', referencedColumnName: 'slug')]
    )]
    private Collection $categories;

    #[ORM\OneToMany(targetEntity: Video::class, mappedBy: 'title')]
    #[ORM\OrderBy(['episodeNumber' => 'ASC'])]
    private Collection $videos;

    public function __construct()
    {
        $this->id = self::uuid4();
        $this->categories = new ArrayCollection();
        $this->videos = new ArrayCollection();
    }

    private static function uuid4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function getId(): string { return $this->id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $description): self { $this->description = $description; return $this; }

    public function getCover(): string { return $this->cover; }
    public function setCover(string $cover): self { $this->cover = $cover; return $this; }

    public function getHero(): string { return $this->hero; }
    public function setHero(string $hero): self { $this->hero = $hero; return $this; }

    public function getReleaseDate(): \DateTimeInterface { return $this->releaseDate; }
    public function setReleaseDate(\DateTimeInterface $releaseDate): self { $this->releaseDate = $releaseDate; return $this; }

    public function isActive(): bool { return $this->active; }
    public function setActive(bool $active): self { $this->active = $active; return $this; }

    public function getType(): string { return $this->type; }
    public function setType(string $type): self { $this->type = $type; return $this; }

    public function getCategories(): Collection { return $this->categories; }
    public function getVideos(): Collection { return $this->videos; }

    public function toArray(): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'description'  => $this->description,
            'cover'        => $this->cover,
            'hero'         => $this->hero,
            'release_date' => $this->releaseDate->format('Y-m-d'),
            'active'       => $this->active,
            'type'         => $this->type,
            'categories'   => $this->categories->map(fn(Category $c) => $c->getSlug())->toArray(),
        ];
    }
}
