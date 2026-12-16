<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'visiteurs_cv')]
class VisiteurCv
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $dateEnregistrement;

    #[ORM\Column(length: 180)]
    private string $nom;

    #[ORM\Column(length: 180)]
    private string $entreprise;

    #[ORM\Column(length: 180)]
    private string $email;

    #[ORM\Column(length: 64)]
    private string $ip;

    public function __construct(string $nom, string $entreprise, string $email, string $ip)
    {
        $this->dateEnregistrement = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Paris'));
        $this->nom = $nom;
        $this->entreprise = $entreprise !== '' ? $entreprise : 'Non renseigné';
        $this->email = $email;
        $this->ip = $ip !== '' ? $ip : 'Inconnue';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateEnregistrement(): \DateTimeImmutable
    {
        return $this->dateEnregistrement;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEntreprise(): string
    {
        return $this->entreprise;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getIp(): string
    {
        return $this->ip;
    }
}
