<?php

namespace source\Models\Faq;

// o que é namespace? é uma região declarativa que agrupa 
// identificadores (nomes de classes, funções, variáveis) 
// para organizar código e evitar colisões de nomes

class Question
{
    private $id;
    private $question;
    private $answer;
    private $type;

    public function __construct(int $id = null, string $question = null, string $answer = null, int $type = null){

        $this->id = $id;
        $this->question = $question;
        $this->answer = $answer;
        $this->type = $type;

    }

    public function getId() :? int {

        return $this->id;

    }

    public function setId(int $id = null){

        $this->id = $id;

    }

    public function getQuestion() :? string {

        return $this->question;

    }

    public function setQuestion(string $question = null){

        $this->question = $question;

    }

    public function getAnswer() :? string {

        return $this->answer;

    }

    public function setAnswer(string $answer = null){

        $this->answer = $answer;

    } 

    public function getType() :? int {

        return $this->type;

    }

    public function setType(int $type = null){

        $this->type = $type;

    }

    public function show() : void{

        echo " <br>
        FAQ {$this->id} <br>
        Categoria: <br>
        Pergunta: {$this->question} <br>
        Resposta: {$this->answer} <br>
        ";
    }

}