<?php
final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(array $config, string $user, string $password): ?PDO
    {

        if (self::$pdo == null) {

            $dsn = "mysql:" . http_build_query($config, "", ";");
            self::$pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            
        }

       return self::$pdo;
    }
}
