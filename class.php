<?php

abstract class Category
{
    abstract public function getMyCategory();
}

class Attualita extends Category
{
    public function getMyCategory()
    {
        echo "La categoria è Attualita \n";
    }
}

class Sport extends Category
{
    public function getMyCategory()
    {
        echo "La categoria è Sport \n";
    }
}

class Gossip extends Category
{
    public function getMyCategory()
    {
        echo "La categoria è Gossip \n";
    }
}

class Storia extends Category
{
    public function getMyCategory()
    {
        echo "La categoria è Storia \n";
    }
}


// class SitoWeb
// {
//     public $category;

//     public function __construct(Category $_category)
//     {
//         $this->category = $_category;
//     }

//     public function getCategory()
//     {
//         $this->category->getMyCategory();
//     }
// }

// $sito1 = new SitoWeb(new Storia);
// print_r($sito1);
// $sito1->getCategory();

