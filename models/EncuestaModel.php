<?php
class EncuestaModel {
    private PDO $db;

    public function __construct() {
        $this->db = new PDO('sqlite:' . __DIR__ . '/../db/encuestas.sqlite');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS encuestas (
                id         INTEGER PRIMARY KEY AUTOINCREMENT,
                titulo     TEXT NOT NULL,
                descripcion TEXT NOT NULL DEFAULT '',
                activa     INTEGER NOT NULL DEFAULT 1,
                creada_en  TEXT NOT NULL DEFAULT (datetime('now','localtime'))
            );
            CREATE TABLE IF NOT EXISTS preguntas (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                encuesta_id INTEGER NOT NULL,
                texto       TEXT NOT NULL,
                orden       INTEGER NOT NULL DEFAULT 0,
                FOREIGN KEY (encuesta_id) REFERENCES encuestas(id)
            );
            CREATE TABLE IF NOT EXISTS opciones (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                pregunta_id INTEGER NOT NULL,
                texto       TEXT NOT NULL,
                FOREIGN KEY (pregunta_id) REFERENCES preguntas(id)
            );
            CREATE TABLE IF NOT EXISTS respuestas (
                id         INTEGER PRIMARY KEY AUTOINCREMENT,
                opcion_id  INTEGER NOT NULL,
                creada_en  TEXT NOT NULL DEFAULT (datetime('now','localtime')),
                FOREIGN KEY (opcion_id) REFERENCES opciones(id)
            );
        ");
    }

    public function todasEncuestas(): array {
        return $this->db->query("
            SELECT e.*, COUNT(DISTINCT r.id) as total_respuestas
            FROM encuestas e
            LEFT JOIN preguntas p ON p.encuesta_id = e.id
            LEFT JOIN opciones o ON o.pregunta_id = p.id
            LEFT JOIN respuestas r ON r.opcion_id = o.id
            GROUP BY e.id ORDER BY e.id DESC
        ")->fetchAll();
    }

    public function porId(int $id): ?array {
        $enc = $this->db->prepare("SELECT * FROM encuestas WHERE id=?");
        $enc->execute([$id]);
        return $enc->fetch() ?: null;
    }

    public function preguntasConOpciones(int $encuestaId): array {
        $pregs = $this->db->prepare("SELECT * FROM preguntas WHERE encuesta_id=? ORDER BY orden");
        $pregs->execute([$encuestaId]);
        $preguntas = $pregs->fetchAll();
        foreach ($preguntas as &$p) {
            $opts = $this->db->prepare("SELECT * FROM opciones WHERE pregunta_id=?");
            $opts->execute([$p['id']]);
            $p['opciones'] = $opts->fetchAll();
        }
        return $preguntas;
    }

    public function resultados(int $encuestaId): array {
        $preguntas = $this->preguntasConOpciones($encuestaId);
        foreach ($preguntas as &$p) {
            $total = 0;
            foreach ($p['opciones'] as &$o) {
                $cnt = $this->db->prepare("SELECT COUNT(*) FROM respuestas WHERE opcion_id=?");
                $cnt->execute([$o['id']]);
                $o['votos'] = (int)$cnt->fetchColumn();
                $total += $o['votos'];
            }
            $p['total_votos'] = $total;
            foreach ($p['opciones'] as &$o) {
                $o['pct'] = $total > 0 ? round(($o['votos'] / $total) * 100) : 0;
            }
        }
        return $preguntas;
    }

    public function crearEncuesta(string $titulo, string $desc, array $preguntas): int {
        $stmt = $this->db->prepare("INSERT INTO encuestas (titulo,descripcion) VALUES (?,?)");
        $stmt->execute([trim($titulo), trim($desc)]);
        $encId = (int)$this->db->lastInsertId();
        foreach ($preguntas as $i => $preg) {
            $texto = trim($preg['texto'] ?? '');
            if (!$texto) continue;
            $sp = $this->db->prepare("INSERT INTO preguntas (encuesta_id,texto,orden) VALUES (?,?,?)");
            $sp->execute([$encId, $texto, $i]);
            $pregId = (int)$this->db->lastInsertId();
            foreach (($preg['opciones'] ?? []) as $opt) {
                $t = trim($opt);
                if (!$t) continue;
                $so = $this->db->prepare("INSERT INTO opciones (pregunta_id,texto) VALUES (?,?)");
                $so->execute([$pregId, $t]);
            }
        }
        return $encId;
    }

    public function responder(int $encuestaId, array $respuestas): void {
        foreach ($respuestas as $opcionId) {
            $stmt = $this->db->prepare("INSERT INTO respuestas (opcion_id) VALUES (?)");
            $stmt->execute([(int)$opcionId]);
        }
    }

    public function eliminar(int $id): void {
        foreach (['respuestas','opciones','preguntas'] as $t) {
            if ($t === 'respuestas') {
                $this->db->exec("DELETE FROM respuestas WHERE opcion_id IN (SELECT o.id FROM opciones o JOIN preguntas p ON o.pregunta_id=p.id WHERE p.encuesta_id=$id)");
            } elseif ($t === 'opciones') {
                $this->db->exec("DELETE FROM opciones WHERE pregunta_id IN (SELECT id FROM preguntas WHERE encuesta_id=$id)");
            } else {
                $this->db->prepare("DELETE FROM preguntas WHERE encuesta_id=?")->execute([$id]);
            }
        }
        $this->db->prepare("DELETE FROM encuestas WHERE id=?")->execute([$id]);
    }
}
