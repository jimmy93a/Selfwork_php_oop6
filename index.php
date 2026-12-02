<?php

require "class.php";

class Post {

public $title;
public $category;
public $tag;

public function __construct($_title, Category $_category, $_tag){

$this->title = $_title;
$this->category = $_category;
$this->tag = $_tag;


}

    // Ho creato un metodo che mostra il titolo, la categoria e i tag dell'articolo
    public function mostraArticolo()
    {
        echo "Titolo: " . $this->title . "\n";
        // echo "Categoria: "; Tolto per evitare una ripetizione, ma a me piaceva comuque molto pe avere una coerenza con tutti e 3 gli attributi.
        $this->category->getMyCategory();
        echo "Tag: " . $this->tag . "\n";
    }
    

}

$storia = new Storia();
$attualita = new Attualita();

$post1 = new Post("La storia di Paolo", $storia, "storia, biografia");
$post2 = new Post("La storia di Marco", $attualita, "attualità, cronaca");
// print_r($post1);
$post1->mostraArticolo();
// print_r($post2);
$post2->mostraArticolo();