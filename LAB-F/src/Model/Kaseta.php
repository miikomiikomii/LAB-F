<?php
namespace App\Model;

use App\Service\Config;

class Kaseta
{
    private ?int $id = null;
    private ?string $nazwa = null;
    private ?string $opis = null;
    private ?string $cena = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): Kaseta
    {
        $this->id = $id;

        return $this;
    }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(?string $nazwa): Kaseta
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getOpis(): ?string
    {
        return $this->opis;
    }

    public function getCena(): ?string
    {
        return $this->cena;
    }

    public function setOpis(?string $opis): Kaseta
    {
        $this->opis = $opis;

        return $this;
    }

    public function setCena(?string $cena): Kaseta
    {
        $this->cena = $cena;

        return $this;
    }

    public static function fromArray($array): Kaseta
    {
        $post = new self();
        $post->fill($array);

        return $post;
    }

    public function fill($array): Kaseta
    {
        if (isset($array['id']) && ! $this->getId()) {
            $this->setId($array['id']);
        }
        if (isset($array['nazwa'])) {
            $this->setNazwa($array['nazwa']);
        }
        if (isset($array['opis'])) {
            $this->setOpis($array['opis']);
        }

        if (isset($array['cena'])) {
            $this->setCena($array['cena']);
        }

        return $this;
    }

    public static function findAll(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM kaseta';
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $posts = [];
        $postsArray = $statement->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($postsArray as $postArray) {
            $posts[] = self::fromArray($postArray);
        }

        return $posts;
    }

    public static function find($id): ?Kaseta
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM kaseta WHERE id = :id';
        $statement = $pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $postArray = $statement->fetch(\PDO::FETCH_ASSOC);
        if (! $postArray) {
            return null;
        }
        $post = Kaseta::fromArray($postArray);

        return $post;
    }

    public function save(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        if (! $this->getId()) {
            $sql = "INSERT INTO kaseta (nazwa, opis, cena) VALUES (:nazwa, :opis, :cena)";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                'nazwa' => $this->getNazwa(),
                'opis' => $this->getOpis(),
                'cena' => $this->getCena()
            ]);

            $this->setId($pdo->lastInsertId());
        } else {
            $sql = "UPDATE kaseta SET nazwa = :nazwa, opis = :opis, cena = :cena WHERE id = :id";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                ':nazwa' => $this->getNazwa(),
                ':opis' => $this->getOpis(),
                ':cena' => $this->getCena(),
                ':id' => $this->getId(),
            ]);
        }
    }

    public function delete(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = "DELETE FROM kaseta WHERE id = :id";
        $statement = $pdo->prepare($sql);
        $statement->execute([
            ':id' => $this->getId(),
        ]);

        $this->setId(null);
        $this->setNazwa(null);
        $this->setOpis(null);
        $this->setCena(null);
    }
}
