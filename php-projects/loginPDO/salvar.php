<?php

require_once 'config.php';


class Disciplina {
    private $disciplina;
    private $duracao;
    private $professor;
    private $horario; 

    public function setDisciplina($disciplina) {
        $this->disciplina = $disciplina;
    }

    public function setDuracao($duracao) {
        $this->duracao = $duracao;
    }

    public function setProfessor($professor) {
        $this->professor = $professor;
    }

    public function setHorario($horario) {
        $this->horario = $horario;
    }

    public function getDisciplina() {
        return $this->disciplina;
    }
    
    public function getDuracao() {
        return $this->duracao;
    }

    public function getProfessor() {
        return $this->professor;
    }

    public function getHorario() {
        return $this->horario;
    }

}

$disciplina1 = new Disciplina();
$disciplina1->setDisciplina(htmlspecialchars($_POST['disciplina']));
$disciplina1->setDuracao(htmlspecialchars($_POST['duracao']));    
$disciplina1->setProfessor(htmlspecialchars($_POST['professor']));
$disciplina1->setHorario(htmlspecialchars($_POST['horario']));

$sql = $conn->prepare(
    "INSERT INTO cronograma (disciplina, duracao, professor, horario) VALUES (?, ?, ?, ?)"
);

$sql->execute([
    $disciplina1->getDisciplina(),
    $disciplina1->getDuracao(),
    $disciplina1->getProfessor(),
    $disciplina1->getHorario()
]);

header("Location: list.php");
exit;

?>

