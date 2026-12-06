<?php
declare(strict_types=1);

/**
 * Clase de conexión a MySQL mediante PDO.
 *
 * Se utiliza una sola instancia de PDO por petición, con:
 *  - Excepciones habilitadas (PDO::ERRMODE_EXCEPTION).
 *  - Sentencias preparadas reales (PDO::ATTR_EMULATE_PREPARES = false).
 *  - Resultados como arrays asociativos.
 */
final class Database
{
    private string $host;
    private int $port;
    private string $dbname;
    private string $user;
    private string $password;
    private string $charset;
    private ?PDO $connection = null;

    /**
     * @param array<string, mixed> $config Configuración devuelta por config/config.php.
     */
    public function __construct(array $config)
    {
        $this->host = (string) ($config['host'] ?? 'localhost');
        $this->port = (int) ($config['port'] ?? 3306);
        $this->dbname = (string) ($config['dbname'] ?? 'dblibreria');
        $this->user = (string) ($config['user'] ?? 'root');
        $this->password = (string) ($config['password'] ?? '');
        $this->charset = (string) ($config['charset'] ?? 'utf8mb4');
    }

    /**
     * Devuelve la conexión PDO, creándola la primera vez.
     *
     * @throws PDOException si no se puede establecer la conexión.
     */
    public function getConnection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $this->host,
            $this->port,
            $this->dbname,
            $this->charset
        );

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ];

        $this->connection = new PDO($dsn, $this->user, $this->password, $opciones);

        return $this->connection;
    }

    /**
     * Cierra la conexión (útil al finalizar un proceso).
     */
    public function close(): void
    {
        $this->connection = null;
    }
}
