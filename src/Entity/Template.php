<?php

namespace App\Entity;

use App\Repository\TemplateRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: TemplateRepository::class)]
class Template
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['template_read', 'category_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['template_read', 'template_write', 'category_read'])]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    #[Groups(['template_read', 'template_write', 'category_read'])]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    private ?string $displayName = null;

    /**
     * @var array<mixed>
     */
    #[ORM\Column(type: 'json')]
    #[Groups(['template_read', 'template_write', 'category_read'])]
    #[Assert\NotBlank]
    #[Assert\Json]
    private array $preview = [];

    /**
     * @var array<mixed>
     */
    #[ORM\Column(type: 'json')]
    #[Groups(['template_read', 'template_write', 'category_read'])]
    #[Assert\NotBlank]
    #[Assert\Json]
    private array $templateData = [];

    #[ORM\ManyToOne(inversedBy: 'templates')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    #[Groups(['template_write'])]
    #[Assert\NotBlank(
        message: 'You must select a category for the template.'
    )]
    private ?Category $category = null;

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

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(string $displayName): static
    {
        $this->displayName = $displayName;
        return $this;
    }

    public function getPreview(): array
    {
        return $this->preview;
    }

    public function setPreview(array $preview): static
    {
        $this->preview = $preview;
        return $this;
    }

    public function getTemplateData(): array
    {
        return $this->templateData;
    }

    public function setTemplateData(array $templateData): static
    {
        $this->templateData = $templateData;
        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;
        return $this;
    }

    #[Groups(['template_read'])]
    public function getCategoryName(): ?string
    {
        return $this->category?->getName();
    }
}