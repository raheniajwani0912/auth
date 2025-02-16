<?php

class Token {
    private static string $table = "tokens";

    protected const TYPES = [
        'REMEMBER_ME' => 0,
        'FORGOT_PASSWORD' => 1
    ];

    protected const EXPIRY = [
        self::TYPES['REMEMBER_ME'] => '+30 minutes',
        self::TYPES['FORGOT_PASSWORD'] => '+10 minutes',
    ];

    public static function migrate(): string {
        $table = self::$table;
        $sql = <<<MIGRATE
        CREATE TABLE IF NOT EXISTS {$table}
        (id INT(11) PRIMARY KEY AUTO_INCREMENT,
        token VARCHAR(255),
        user_id VARCHAR(255),
        expires_at DATETIME,
        type tinyint)
        MIGRATE;
        return $sql;
    }

    public static function createRememberMeToken(QueryBuilder $query, int $userId): array|bool {
        return self::create($query, $userId, self::TYPES['REMEMBER_ME']);
    }

    public static function createForgotPasswordToken(QueryBuilder $query, int $userId): array|bool {
        return self::create($query, $userId, self::TYPES['FORGOT_PASSWORD']);
    }

    public static function create(QueryBuilder $query, int $userId, int $type): array|bool {
        $existingToken = self::getValidExistingToken($query, $userId, $type);

        if($existingToken) {
            return $existingToken;
        }

        $data['token'] = Hash::generateToken($userId, $type);
        $currentDateTime = now();
        $dt = new DateTimeImmutable($currentDateTime);
        $dt = $dt->modify(self::EXPIRY[$type]);

        $data['expires_at'] = $dt->format("Y-m-d H:i:s");
        $data['user_id'] = $userId;
        $data['type'] = $type;

        return $query->table(self::$table)
                     ->insert($data) ? $data : false;
    }

    public static function getValidExistingToken(QueryBuilder $query, int $userId, int $type): array|bool {
        $currentDateTime = now();
        return $query->table(self::$table)
                     ->where('type','=',$type)
                     ->where('user_id', '=', $userId)
                     ->where('expires_at', '>', $currentDateTime)
                     ->first();
    }

    public static function isValid(QueryBuilder $query, string $token): array|bool {
        $currentDateTime = now();
        return $query->table(self::$table)
                     ->where('token','=',$token)
                     ->where('expires_at', '>', $currentDateTime)
                     ->first();
    }

    public static function deleteToken(QueryBuilder $query, string $token) {
        $query->table(self::$table)
              ->where('token','=',$token)
              ->delete();
    }

}