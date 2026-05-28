<?php
require_once __DIR__ . '/../models/EncuestaModel.php';

class EncuestasController {
    private EncuestaModel $model;
    public function __construct() { $this->model = new EncuestaModel(); }

    public function index(): void {
        $pageTitle='Plataforma de Encuestas'; $pageSubtitle='Crea y responde encuestas en línea';
        $encuestas = $this->model->todasEncuestas();
        require_once __DIR__.'/../views/layout/header.php';
        require_once __DIR__.'/../views/encuestas/index.php';
        require_once __DIR__.'/../views/layout/footer.php';
    }

    public function crear(): void {
        $pageTitle='Nueva Encuesta'; $pageSubtitle='Plataforma de Encuestas'; $error=null;
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $titulo = trim($_POST['titulo'] ?? '');
            $desc   = trim($_POST['descripcion'] ?? '');
            $preguntas = $_POST['preguntas'] ?? [];
            if (!$titulo) { $error='El título es obligatorio.'; }
            elseif (empty($preguntas)) { $error='Agrega al menos una pregunta.'; }
            else {
                $this->model->crearEncuesta($titulo, $desc, $preguntas);
                header('Location: index.php'); exit;
            }
        }
        require_once __DIR__.'/../views/layout/header.php';
        require_once __DIR__.'/../views/encuestas/crear.php';
        require_once __DIR__.'/../views/layout/footer.php';
    }

    public function responder(): void {
        $enc = $this->model->porId((int)($_GET['id']??0));
        if (!$enc) { header('Location: index.php'); exit; }
        $pageTitle=$enc['titulo']; $pageSubtitle='Plataforma de Encuestas'; $exito=false;
        $preguntas = $this->model->preguntasConOpciones($enc['id']);
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $resp = array_values($_POST['respuesta'] ?? []);
            if (!empty($resp)) { $this->model->responder($enc['id'], $resp); $exito=true; }
        }
        require_once __DIR__.'/../views/layout/header.php';
        require_once __DIR__.'/../views/encuestas/responder.php';
        require_once __DIR__.'/../views/layout/footer.php';
    }

    public function resultados(): void {
        $enc = $this->model->porId((int)($_GET['id']??0));
        if (!$enc) { header('Location: index.php'); exit; }
        $pageTitle='Resultados: '.$enc['titulo']; $pageSubtitle='Plataforma de Encuestas';
        $preguntas = $this->model->resultados($enc['id']);
        require_once __DIR__.'/../views/layout/header.php';
        require_once __DIR__.'/../views/encuestas/resultados.php';
        require_once __DIR__.'/../views/layout/footer.php';
    }

    public function eliminar(): void {
        if ($_SERVER['REQUEST_METHOD']==='POST') $this->model->eliminar((int)($_POST['id']??0));
        header('Location: index.php'); exit;
    }
}
