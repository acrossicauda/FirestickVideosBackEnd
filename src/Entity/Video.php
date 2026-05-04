<?php

namespace App\Entity;

use App\Repository\VideoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VideoRepository::class)]
#[ORM\Table(name: 'video')]
class Video
{
    #[ORM\Id]
    #[ORM\Column(type: 'guid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'NONE')]
    private string $id;

    #[ORM\ManyToOne(targetEntity: Title::class, inversedBy: 'videos')]
    #[ORM\JoinColumn(name: 'title_id', referencedColumnName: 'id', nullable: false)]
    private Title $title;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(name: 'episode_number', type: 'integer')]
    private int $episodeNumber;

    #[ORM\Column(type: 'integer')]
    private int $duration;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(name: 'video_url', type: 'string', length: 1024)]
    private string $videoUrl;

    public function __construct()
    {
        $this->id = self::uuid4();
    }

    private static function uuid4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function getId(): string { return $this->id; }

    public function getTitle(): Title { return $this->title; }
    public function setTitle(Title $title): self { $this->title = $title; return $this; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }

    public function getEpisodeNumber(): int { return $this->episodeNumber; }
    public function setEpisodeNumber(int $episodeNumber): self { $this->episodeNumber = $episodeNumber; return $this; }

    public function getDuration(): int { return $this->duration; }
    public function setDuration(int $duration): self { $this->duration = $duration; return $this; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $description): self { $this->description = $description; return $this; }

    public function getVideoUrl(): string { return $this->videoUrl; }
    public function setVideoUrl(string $videoUrl): self { $this->videoUrl = $videoUrl; return $this; }

    public function toArray(): array
    {
        return [
            'id'             => $this->id,
            'title_id'       => $this->title->getId(),
            'name'           => $this->name,
            'episode_number' => $this->episodeNumber,
            'duration'       => $this->duration,
            'description'    => $this->description,
            'video_url'      => $this->videoUrl,
        ];
    }
}
