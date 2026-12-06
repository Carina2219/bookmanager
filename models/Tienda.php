<?php
declare(strict_types=1);

/**
 * Modelo Tienda
 * ------------------------------------------------------------
 * Encapsula los datos y las operaciones CRUD de la tabla "tiendas".
 * La tabla usa una clave primaria de texto (id_tienda, VARCHAR(4)),
 * tal como aparece en la base de datos clásica de librería.
 * Todas las consultas utilizan sentencias preparadas con PDO.
 */
class Tienda
{
    private PDO $db;

    private string $idTienda = '';
    private string $nombreTienda = '';
    private string $direccion = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $codPostal = '';
    private string $terminos = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Lista todas las tiendas ordenadas por nombre.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda AS direccion,
                       ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                ORDER BY nombre_tienda ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Busca tiendas por ID, nombre, ciudad, estado o código postal.
     *
     * @return array<int, array<string, mixed>>
     */
    public function buscar(string $termino): array
    {
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda AS direccion,
                       ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                WHERE id_tienda LIKE :termino1
                   OR nombre_tienda LIKE :termino2
                   OR ciudad LIKE :termino3
                   OR estado LIKE :termino4
                   OR cod_postal LIKE :termino5
                ORDER BY nombre_tienda ASC';

        $busqueda = '%' . $termino . '%';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':termino1' => $busqueda,
            ':termino2' => $busqueda,
            ':termino3' => $busqueda,
            ':termino4' => $busqueda,
            ':termino5' => $busqueda,
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Obtiene una tienda por su ID.
     *
     * @return array<string, mixed>|null
     */
    public function getById(string $id): ?array
    {
        $sql = 'SELECT id_tienda, nombre_tienda, direcc_tienda AS direccion,
                       ciudad, estado, pais, cod_postal, terminos
                FROM tiendas
                WHERE id_tienda = :id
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
     * Inserta una nueva tienda.
     *
     * @param array<string, mixed> $datos
     */
    public function create(array $datos): bool
    {
        $errores = $this->validar($datos);

        if ($errores === [] && $this->existeId(trim((string) ($datos['id_tienda'] ?? '')))) {
            $errores['id_tienda'] = 'Ya existe una tienda con ese ID.';
        }

        if ($errores !== []) {
            throw new InvalidArgumentException('Los datos de la tienda no son válidos.');
        }

        $this->asignar($datos);

        $sql = 'INSERT INTO tiendas
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direccion, :ciudad, :estado, :pais, :cod_postal, :terminos)';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_tienda'     => $this->idTienda,
            ':nombre_tienda' => $this->nombreTienda,
            ':direccion'     => $this->direccion,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->codPostal,
            ':terminos'      => $this->terminos,
        ]);
    }

    /**
     * Actualiza una tienda existente. El ID no se modifica.
     *
     * @param array<string, mixed> $datos
     */
    public function update(string $id, array $datos): bool
    {
        if ($this->validar($datos) !== []) {
            throw new InvalidArgumentException('Los datos de la tienda no son válidos.');
        }

        $this->asignar($datos);

        $sql = 'UPDATE tiendas
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direccion,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre_tienda' => $this->nombreTienda,
            ':direccion'     => $this->direccion,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->codPostal,
            ':terminos'      => $this->terminos,
            ':id_tienda'     => $id,
        ]);
    }

    /** Elimina una tienda por su ID. */
    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');

        return $stmt->execute([':id' => $id]);
    }

    /** Devuelve el total de tiendas registradas. */
    public function contar(): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas');
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /** Comprueba si ya existe una tienda con ese ID. */
    public function existeId(string $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tiendas WHERE id_tienda = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Valida los datos recibidos del formulario.
     *
     * @param array<string, mixed> $datos
     * @return array<string, string> Errores indexados por campo.
     */
    public function validar(array $datos): array
    {
        $errores = [];

        $id = trim((string) ($datos['id_tienda'] ?? ''));
        $nombre = trim((string) ($datos['nombre_tienda'] ?? ''));
        $direccion = trim((string) ($datos['direccion'] ?? ''));
        $ciudad = trim((string) ($datos['ciudad'] ?? ''));
        $estado = trim((string) ($datos['estado'] ?? ''));
        $pais = trim((string) ($datos['pais'] ?? ''));
        $codPostal = trim((string) ($datos['cod_postal'] ?? ''));
        $terminos = trim((string) ($datos['terminos'] ?? ''));

        if ($id === '') {
            $errores['id_tienda'] = 'El ID de la tienda es obligatorio.';
        } elseif (!preg_match('/^[A-Za-z0-9-]{1,4}$/', $id)) {
            $errores['id_tienda'] = 'Usa de 1 a 4 letras, números o guiones.';
        }

        if ($nombre === '') {
            $errores['nombre_tienda'] = 'El nombre de la tienda es obligatorio.';
        } elseif (mb_strlen($nombre) > 40) {
            $errores['nombre_tienda'] = 'El nombre no puede superar los 40 caracteres.';
        }

        if ($direccion === '') {
            $errores['direccion'] = 'La dirección es obligatoria.';
        } elseif (mb_strlen($direccion) > 40) {
            $errores['direccion'] = 'La dirección no puede superar los 40 caracteres.';
        }

        if ($ciudad === '') {
            $errores['ciudad'] = 'La ciudad es obligatoria.';
        } elseif (mb_strlen($ciudad) > 15) {
            $errores['ciudad'] = 'La ciudad no puede superar los 15 caracteres.';
        }

        if (mb_strlen($estado) > 2) {
            $errores['estado'] = 'El estado/provincia no puede superar los 2 caracteres.';
        }

        if (mb_strlen($pais) > 3) {
            $errores['pais'] = 'El país no puede superar los 3 caracteres.';
        }

        if ($codPostal !== '' && !preg_match('/^[0-9A-Za-z-]{1,5}$/', $codPostal)) {
            $errores['cod_postal'] = 'El código postal debe tener hasta 5 caracteres válidos.';
        }

        if (mb_strlen($terminos) > 6) {
            $errores['terminos'] = 'Los términos no pueden superar los 6 caracteres.';
        }

        return $errores;
    }

    /** @param array<string, mixed> $datos */
    private function asignar(array $datos): void
    {
        $this->idTienda = trim((string) ($datos['id_tienda'] ?? ''));
        $this->nombreTienda = trim((string) ($datos['nombre_tienda'] ?? ''));
        $this->direccion = trim((string) ($datos['direccion'] ?? ''));
        $this->ciudad = trim((string) ($datos['ciudad'] ?? ''));
        $this->estado = trim((string) ($datos['estado'] ?? ''));
        $this->pais = trim((string) ($datos['pais'] ?? ''));
        $this->codPostal = trim((string) ($datos['cod_postal'] ?? ''));
        $this->terminos = trim((string) ($datos['terminos'] ?? ''));
    }

    /** @param array<string, mixed> $fila */
    private function hidratar(array $fila): void
    {
        $this->idTienda = (string) $fila['id_tienda'];
        $this->nombreTienda = (string) $fila['nombre_tienda'];
        $this->direccion = (string) $fila['direccion'];
        $this->ciudad = (string) $fila['ciudad'];
        $this->estado = (string) $fila['estado'];
        $this->pais = (string) $fila['pais'];
        $this->codPostal = (string) $fila['cod_postal'];
        $this->terminos = (string) $fila['terminos'];
    }

    public function getIdTienda(): string
    {
        return $this->idTienda;
    }

    public function getNombreTienda(): string
    {
        return $this->nombreTienda;
    }

    public function getDireccion(): string
    {
        return $this->direccion;
    }

    public function getCiudad(): string
    {
        return $this->ciudad;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getPais(): string
    {
        return $this->pais;
    }

    public function getCodPostal(): string
    {
        return $this->codPostal;
    }

    public function getTerminos(): string
    {
        return $this->terminos;
    }
}
