<?php
interface BookRepositoryInterface
{
public function all (): array;
public function save(string $title): void;
}
class MemoryBookRepository implements BookRepositoryInterface
{
    private array $books = ["O'tkan kunlar", "Mehrobdan chayon"];
    public function all():array
    {
        return $this->books;
    }
    public function save(string $title): void
    {
        $this->books[] = $title;
    }
}
$ombor = new MemoryBookRepository();
$ombor->save("Ikki eshik orasi");
print_r($ombor->all());
class EmptyBookRepository implements BookRepositoryInterface
{
    public function all(): array
    {
        return [ "Hozircha zaxira omborda kitob yo'q" ];
    }
    public function save(string $title): void
    {}
}
function KitoblarniChiqar(BookRepositoryInterface $repo): void
{
    foreach ($repo->all() as $kitob){
        echo"- " . $kitob . "\n";
    }
}
echo "\nAsosiy ombor:\n";
kitoblarniChiqar($ombor);

echo "\nZaxira ombor:\n";
$zaxira = new EmptyBookRepository();
kitoblarniChiqar($zaxira);