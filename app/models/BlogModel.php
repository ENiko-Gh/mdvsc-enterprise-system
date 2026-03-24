<?php

/**
 * BlogModel.php
 * Modelo de Blog - Milagro de Vida
 * Ubicación: app/models/BlogModel.php
 */
class BlogModel
{

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // ── Obtener posts publicados (para landing) ───────────────
    public function getPublicados(int $limite = 3, string $lang = 'es'): array
    {
        $stmt = $this->db->prepare("
            SELECT id, slug, categoria, imagen_url, fecha_pub, vistas,
                   titulo_{$lang}   AS titulo,
                   excerpt_{$lang}  AS excerpt,
                   autor_nombre     AS autor
            FROM blog_posts
            WHERE publicado = 1 AND destacado = 1
            ORDER BY fecha_pub DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Todos los posts para el dashboard ────────────────────
    public function getTodos(string $buscar = '', string $cat = '', string $estado = ''): array
    {
        $where = ['1=1'];
        $params = [];

        if ($buscar) {
            $where[] = '(titulo_es LIKE :b OR titulo_en LIKE :b2 OR categoria LIKE :b3)';
            $params[':b']  = "%$buscar%";
            $params[':b2'] = "%$buscar%";
            $params[':b3'] = "%$buscar%";
        }
        if ($cat) {
            $where[] = 'categoria = :cat';
            $params[':cat'] = $cat;
        }
        if ($estado !== '') {
            $where[] = 'publicado = :pub';
            $params[':pub'] = (int)$estado;
        }

        $sql = "SELECT id, titulo_es, titulo_en, categoria, publicado, destacado,
                       autor_nombre, fecha_pub, vistas, created_at
                FROM blog_posts
                WHERE " . implode(' AND ', $where) . "
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Un post por ID ────────────────────────────────────────
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM blog_posts WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // ── Un post por slug (público) ────────────────────────────
    public function getBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM blog_posts WHERE slug = :slug AND publicado = 1"
        );
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            // Incrementar vistas
            $this->db->prepare("UPDATE blog_posts SET vistas = vistas + 1 WHERE id = :id")
                ->execute([':id' => $row['id']]);
        }
        return $row ?: null;
    }

    // ── Crear post ────────────────────────────────────────────
    public function crear(array $d): int
    {
        $slug = $this->generarSlug($d['titulo_es'], $d['slug'] ?? '');
        $stmt = $this->db->prepare("
            INSERT INTO blog_posts
                (titulo_es, titulo_en, excerpt_es, excerpt_en,
                 contenido_es, contenido_en, categoria, imagen_url,
                 slug, publicado, destacado, autor_id, autor_nombre, fecha_pub)
            VALUES
                (:titulo_es, :titulo_en, :excerpt_es, :excerpt_en,
                 :contenido_es, :contenido_en, :categoria, :imagen_url,
                 :slug, :publicado, :destacado, :autor_id, :autor_nombre, :fecha_pub)
        ");
        $stmt->execute([
            ':titulo_es'    => $d['titulo_es'],
            ':titulo_en'    => $d['titulo_en']    ?? null,
            ':excerpt_es'   => $d['excerpt_es'],
            ':excerpt_en'   => $d['excerpt_en']   ?? null,
            ':contenido_es' => $d['contenido_es'],
            ':contenido_en' => $d['contenido_en'] ?? null,
            ':categoria'    => $d['categoria'],
            ':imagen_url'   => $d['imagen_url']   ?? null,
            ':slug'         => $slug,
            ':publicado'    => (int)($d['publicado'] ?? 0),
            ':destacado'    => (int)($d['destacado'] ?? 0),
            ':autor_id'     => $d['autor_id']     ?? null,
            ':autor_nombre' => $d['autor_nombre'] ?? null,
            ':fecha_pub'    => $d['fecha_pub']    ?? date('Y-m-d'),
        ]);
        return (int)$this->db->lastInsertId();
    }

    // ── Actualizar post ───────────────────────────────────────
    public function actualizar(int $id, array $d): bool
    {
        $slug = $this->generarSlug($d['titulo_es'], $d['slug'] ?? '', $id);
        $stmt = $this->db->prepare("
            UPDATE blog_posts SET
                titulo_es    = :titulo_es,
                titulo_en    = :titulo_en,
                excerpt_es   = :excerpt_es,
                excerpt_en   = :excerpt_en,
                contenido_es = :contenido_es,
                contenido_en = :contenido_en,
                categoria    = :categoria,
                imagen_url   = :imagen_url,
                slug         = :slug,
                publicado    = :publicado,
                destacado    = :destacado,
                autor_nombre = :autor_nombre,
                fecha_pub    = :fecha_pub
            WHERE id = :id
        ");
        return $stmt->execute([
            ':titulo_es'    => $d['titulo_es'],
            ':titulo_en'    => $d['titulo_en']    ?? null,
            ':excerpt_es'   => $d['excerpt_es'],
            ':excerpt_en'   => $d['excerpt_en']   ?? null,
            ':contenido_es' => $d['contenido_es'],
            ':contenido_en' => $d['contenido_en'] ?? null,
            ':categoria'    => $d['categoria'],
            ':imagen_url'   => $d['imagen_url']   ?? null,
            ':slug'         => $slug,
            ':publicado'    => (int)($d['publicado'] ?? 0),
            ':destacado'    => (int)($d['destacado'] ?? 0),
            ':autor_nombre' => $d['autor_nombre'] ?? null,
            ':fecha_pub'    => $d['fecha_pub']    ?? date('Y-m-d'),
            ':id'           => $id,
        ]);
    }

    // ── Eliminar post ─────────────────────────────────────────
    public function eliminar(int $id): bool
    {
        return $this->db->prepare("DELETE FROM blog_posts WHERE id = :id")
            ->execute([':id' => $id]);
    }

    // ── Cambiar estado publicado ──────────────────────────────
    public function togglePublicado(int $id): bool
    {
        return $this->db->prepare(
            "UPDATE blog_posts SET publicado = IF(publicado=1, 0, 1) WHERE id = :id"
        )->execute([':id' => $id]);
    }

    // ── Categorías disponibles ────────────────────────────────
    public function getCategorias(): array
    {
        try {
            return $this->db->query(
                "SELECT nombre_es, nombre_en, color FROM blog_categorias WHERE activo=1 ORDER BY nombre_es"
            )->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [
                ['nombre_es' => 'Comunidad', 'nombre_en' => 'Community', 'color' => '#2d6a4f'],
                ['nombre_es' => 'Salud',    'nombre_en' => 'Health',   'color' => '#0284c7'],
                ['nombre_es' => 'Familia',  'nombre_en' => 'Family',   'color' => '#dc2626'],
                ['nombre_es' => 'Servicios', 'nombre_en' => 'Services', 'color' => '#7c3aed'],
                ['nombre_es' => 'Eventos',  'nombre_en' => 'Events',   'color' => '#d97706'],
                ['nombre_es' => 'Noticias', 'nombre_en' => 'News',     'color' => '#059669'],
            ];
        }
    }

    // ── Estadísticas rápidas ──────────────────────────────────
    public function getStats(): array
    {
        $row = $this->db->query("
            SELECT
                COUNT(*)                              AS total,
                SUM(publicado = 1)                    AS publicados,
                SUM(publicado = 0)                    AS borradores,
                COALESCE(SUM(vistas), 0)              AS vistas_total
            FROM blog_posts
        ")->fetch(PDO::FETCH_ASSOC);
        return $row ?: ['total' => 0, 'publicados' => 0, 'borradores' => 0, 'vistas_total' => 0];
    }

    // ── Helper: generar slug único ────────────────────────────
    private function generarSlug(string $texto, string $slugManual = '', int $excludeId = 0): string
    {
        $base = $slugManual ?: $texto;
        $slug = strtolower(trim(preg_replace(
            '/[^a-z0-9]+/i',
            '-',
            iconv('UTF-8', 'ASCII//TRANSLIT', $base)
        ), '-'));

        $original = $slug;
        $i = 1;
        while (true) {
            $check = $this->db->prepare(
                "SELECT id FROM blog_posts WHERE slug = :slug AND id != :id"
            );
            $check->execute([':slug' => $slug, ':id' => $excludeId]);
            if (!$check->fetch()) break;
            $slug = $original . '-' . $i++;
        }
        return $slug;
    }
}
