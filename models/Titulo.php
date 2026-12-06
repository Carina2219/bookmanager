<?php
declare(strict_types=1);

/**
 * Modelo Titulo (libro)
 * ------------------------------------------------------------
 * Gestiona el CRUD de la tabla "titulos" y la carga de
 * publicadores para el <select> del formulario.
 *
 * La estructura corresponde a la base de datos clásica de
 * librería: id_titulo e id_pub son claves de texto, y los campos
 * comerciales son precio, avance, total_ventas y contrato.
 */
class Titulo
{
    private PDO $db;

    private string $idTitulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $idPub = '';
    private float $precio = 0.0;
    private float $avance = 0.0;
    private int $totalVentas = 0;
    private string $notas = '';
    private string $fechaPub = '';
    private string $contrato = '1';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Columnas comunes de las consultas de títulos.
     * La fecha se devuelve como Y-m-d para el <input type="date">.
     */
    private const SELECT_COLUMNAS = 't.id_titulo, t.titulo, t.tipo, t.id_pub, t.precio, t.avance,
                       t.total_ventas, t.notas, DATE_FORMAT(t.fecha_pub, \'%Y-%m-%d\') AS fecha_pub,
                       t.contrato, p.nombre_pub';

    /**
     * Lista todos los títulos junto con el nombre de su editorial.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT ' . self::SELECT_COLUMNAS . '
                FROM titulos t
                INNER JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.titulo ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Busca títulos por ID, título, tipo o editorial.
     *
     * @return array<int, array<string, mixed>>
     */
    public function buscar(string $termino): array
    {
        $sql = 'SELECT ' . self::SELECT_COLUMNAS . '
                FROM titulos t
                INNER JOIN publicadores p ON p.id_pub = t.id_pub
                WHERE t.id_titulo LIKE :termino1
                   OR t.titulo LIKE :termino2
                   OR t.tipo LIKE :termino3
                   OR p.nombre_pub LIKE :termino4
                ORDER BY t.titulo ASC';

        $busqueda = '%' . $termino . '%';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':termino1' => $busqueda,
            ':termino2' => $busqueda,
            ':termino3' => $busqueda,
            ':termino4' => $busqueda,
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Obtiene un título por su ID.
     *
     * @return array<string, mixed>|null
     */
    public function getById(string $id): ?array
    {
        $sql = 'SELECT ' . self::SELECT_COLUMNAS . '
                FROM titulos t
                INNER JOIN publicadores p ON p.id_pub = t.id_pub
                WHERE t.id_titulo = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();

        if ($fila === false) {
            return null;
        }

        $this->hidratar($fila);

        return $fila;
    }

    /**
     * Lista los publicadores para el campo <select>.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPublicadores(): array
    {
        $sql = 'SELECT id_pub, nombre_pub
                FROM publicadores
                ORDER BY nombre_pub ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Inserta un nuevo título.
     *
     * @param array<string, mixed> $datos
     */
    public function create(array $datos): bool
    {
        if ($this->validar($datos) !== []) {
            throw new InvalidArgumentException('Los datos del título no son válidos.');
        }

        $this->asignar($datos);

        $sql = 'INSERT INTO titulos
                    (id_titulo, titulo, tipo, id_pub, precio, avance,
                     total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance,
                     :total_ventas, :notas, :fecha_pub, :contrato)';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_titulo'    => $this->idTitulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->idPub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->totalVentas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fechaPub . ' 00:00:00',
            ':contrato'     => $this->contrato,
        ]);
    }

    /**
     * Actualiza un título existente (el ID no se modifica).
     *
     * @param array<string, mixed> $datos
     */
    public function update(string $id, array $datos): bool
    {
        if ($this->validar($datos, true, $id) !== []) {
            throw new InvalidArgumentException('Los datos del título no son válidos.');
        }

        $this->asignar($datos);

        $sql = 'UPDATE titulos
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id_titulo';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->idPub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->totalVentas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fechaPub . ' 00:00:00',
            ':contrato'     => $this->contrato,
            ':id_titulo'    => $id,
        ]);
    }

    /** Elimina un título por su ID. */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');

        return $stmt->execute([':id' => $id]);
    }

    /** Devuelve el total de títulos. */
    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** Devuelve el total de editoriales/publicadores. */
    public function contarPublicadores(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** Precio promedio del catálogo. */
    public function promedioPrecio(): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(AVG(precio), 0) FROM titulos');
        $stmt->execute();

        return (float) $stmt->fetchColumn();
    }

    /**
     * Títulos más recientes para el panel de inicio.
     *
     * @return array<int, array<string, mixed>>
     */
    public function recientes(int $limite = 5): array
    {
        $sql = 'SELECT t.id_titulo, t.titulo, t.precio,
                       DATE_FORMAT(t.fecha_pub, \'%Y-%m-%d\') AS fecha_pub, p.nombre_pub
                FROM titulos t
                INNER JOIN publicadores p ON p.id_pub = t.id_pub
                ORDER BY t.fecha_pub DESC, t.titulo ASC
                LIMIT :limite';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Valida los datos del formulario de títulos.
     *
     * @param array<string, mixed> $datos
     * @return array<string, string>
     */
    public function validar(array $datos, bool $esEdicion = false, ?string $idOriginal = null): array
    {
        $errores = [];

        $id = trim((string) ($datos['id_titulo'] ?? ''));
        $titulo = trim((string) ($datos['titulo'] ?? ''));
        $tipo = trim((string) ($datos['tipo'] ?? ''));
        $idPub = trim((string) ($datos['id_pub'] ?? ''));
        $precio = (string) ($datos['precio'] ?? '');
        $avance = (string) ($datos['avance'] ?? '');
        $totalVentas = (string) ($datos['total_ventas'] ?? '');
        $fechaPub = trim((string) ($datos['fecha_pub'] ?? ''));
        $notas = trim((string) ($datos['notas'] ?? ''));
        $contrato = (string) ($datos['contrato'] ?? '0');

        if ($id === '') {
            $errores['id_titulo'] = 'El ID del título es obligatorio.';
        } elseif (!preg_match('/^[A-Za-z0-9-]{1,6}$/', $id)) {
            $errores['id_titulo'] = 'Usa solo letras, números o guiones (máx. 6).';
        } elseif (!$esEdicion && $this->existeId($id)) {
            $errores['id_titulo'] = 'Ya existe un título con ese ID.';
        } elseif ($esEdicion && $idOriginal !== null && $id !== $idOriginal) {
            $errores['id_titulo'] = 'El ID del título no se puede modificar.';
        }

        if ($titulo === '') {
            $errores['titulo'] = 'El título del libro es obligatorio.';
        } elseif (mb_strlen($titulo) > 60) {
            $errores['titulo'] = 'El título no puede superar los 60 caracteres.';
        }

        if ($tipo === '') {
            $errores['tipo'] = 'Selecciona un tipo de publicación.';
        } elseif (mb_strlen($tipo) > 15) {
            $errores['tipo'] = 'El tipo no puede superar los 15 caracteres.';
        }

        if ($idPub === '') {
            $errores['id_pub'] = 'Selecciona una editorial válida.';
        } elseif (!preg_match('/^[A-Za-z0-9]{1,4}$/', $idPub)) {
            $errores['id_pub'] = 'El ID de la editorial no es válido.';
        } elseif (!$this->existePublicador($idPub)) {
            $errores['id_pub'] = 'La editorial seleccionada no existe.';
        }

        if ($precio === '' || !is_numeric($precio)) {
            $errores['precio'] = 'El precio es obligatorio y debe ser numérico.';
        } elseif ((float) $precio < 0) {
            $errores['precio'] = 'El precio no puede ser negativo.';
        } elseif ((float) $precio > 99999999.99) {
            $errores['precio'] = 'El precio es demasiado alto.';
        }

        if ($avance === '' || !is_numeric($avance)) {
            $errores['avance'] = 'El avance es obligatorio y debe ser numérico.';
        } elseif ((float) $avance < 0) {
            $errores['avance'] = 'El avance no puede ser negativo.';
        }

        if ($totalVentas === '' || !is_numeric($totalVentas)) {
            $errores['total_ventas'] = 'El total de ventas es obligatorio y debe ser numérico.';
        } elseif ((int) $totalVentas < 0) {
            $errores['total_ventas'] = 'El total de ventas no puede ser negativo.';
        }

        if ($fechaPub === '') {
            $errores['fecha_pub'] = 'La fecha de publicación es obligatoria.';
        } else {
            $fecha = DateTime::createFromFormat('Y-m-d', $fechaPub);
            if ($fecha === false || $fecha->format('Y-m-d') !== $fechaPub) {
                $errores['fecha_pub'] = 'La fecha de publicación no es válida.';
            }
        }

        if (mb_strlen($notas) > 255) {
            $errores['notas'] = 'Las notas no pueden superar los 255 caracteres.';
        }

        if ($contrato !== '0' && $contrato !== '1') {
            $errores['contrato'] = 'El valor del contrato no es válido.';
        }

        return $errores;
    }

    /** Comprueba si ya existe un título con ese ID. */
    public function existeId(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM titulos WHERE id_titulo = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /** Comprueba si existe un publicador. */
    public function existePublicador(string $idPub): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM publicadores WHERE id_pub = :id');
        $stmt->execute([':id' => $idPub]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /** @param array<string, mixed> $datos */
    private function asignar(array $datos): void
    {
        $this->idTitulo = trim((string) ($datos['id_titulo'] ?? ''));
        $this->titulo = trim((string) ($datos['titulo'] ?? ''));
        $this->tipo = trim((string) ($datos['tipo'] ?? ''));
        $this->idPub = trim((string) ($datos['id_pub'] ?? ''));
        $this->precio = (float) ($datos['precio'] ?? 0);
        $this->avance = (float) ($datos['avance'] ?? 0);
        $this->totalVentas = (int) ($datos['total_ventas'] ?? 0);
        $this->notas = trim((string) ($datos['notas'] ?? ''));
        $this->fechaPub = trim((string) ($datos['fecha_pub'] ?? ''));
        $this->contrato = (string) ($datos['contrato'] ?? '0') === '1' ? '1' : '0';
    }

    /** @param array<string, mixed> $fila */
    private function hidratar(array $fila): void
    {
        $this->idTitulo = (string) $fila['id_titulo'];
        $this->titulo = (string) $fila['titulo'];
        $this->tipo = (string) $fila['tipo'];
        $this->idPub = (string) $fila['id_pub'];
        $this->precio = (float) ($fila['precio'] ?? 0);
        $this->avance = (float) ($fila['avance'] ?? 0);
        $this->totalVentas = (int) ($fila['total_ventas'] ?? 0);
        $this->notas = (string) ($fila['notas'] ?? '');
        $this->fechaPub = (string) ($fila['fecha_pub'] ?? '');
        $this->contrato = (string) ($fila['contrato'] ?? '0');
    }

    public function getIdTitulo(): string
    {
        return $this->idTitulo;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function getIdPub(): string
    {
        return $this->idPub;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getAvance(): float
    {
        return $this->avance;
    }

    public function getTotalVentas(): int
    {
        return $this->totalVentas;
    }

    public function getNotas(): string
    {
        return $this->notas;
    }

    public function getFechaPub(): string
    {
        return $this->fechaPub;
    }

    public function getContrato(): string
    {
        return $this->contrato;
    }
}
