<?php

namespace App\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use PDO;
use PDOException;

/**
 * En el hosting compartido, MySQL a veces rechaza conexiones por unos instantes
 * ("demasiadas conexiones" o no responde tras un reinicio). En vez de fallar de una,
 * se espera un momento y se reintenta; si sigue sin responder, sale el aviso de 503.
 */
final class RetryingMySqlConnector extends MySqlConnector
{
    /** Pausas antes de cada reintento, en milisegundos (máximo 1 s en total). */
    private const WAITS_MS = [250, 750];

    /** 1040 demasiadas conexiones · 1203 límite del usuario · 2002 no responde. */
    private const TRANSIENT = '/\[(1040|1203|2002)\]/';

    /** Tiempo máximo para abrir cada conexión, en segundos. */
    private const CONNECT_TIMEOUT_S = 3;

    public function createConnection($dsn, array $config, array $options)
    {
        // Sin esto, una base de datos colgada deja la página esperando hasta 60 s por intento.
        $options[PDO::ATTR_TIMEOUT] ??= self::CONNECT_TIMEOUT_S;

        foreach (self::WAITS_MS as $wait) {
            try {
                return parent::createConnection($dsn, $config, $options);
            } catch (PDOException $e) {
                if (! preg_match(self::TRANSIENT, $e->getMessage())) {
                    throw $e;
                }

                usleep($wait * 1000);
            }
        }

        return parent::createConnection($dsn, $config, $options);
    }
}
