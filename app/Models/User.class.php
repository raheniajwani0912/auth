<?php

class User{
    private QueryBuilder $query;
    protected string $table = "users";

    public static function migrate() : string {
        $sql = <<<MIGRATE
        CREATE TABLE IF NOT EXISTS users
        (id INT(11) PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(255),
        email VARCHAR(255),
        password VARCHAR(255))
        MIGRATE;

        return $sql;
    }

    public function __construct(QueryBuilder $query)
    {
        $this->query = $query;
    }

    public static function persist(QueryBuilder $query, array $data):bool {
        $data = only($data,['username','email','password']);
        $data['password'] = Hash :: make($data['password']);

        return $query->table('users')
                     ->insert($data);
    }

    public static function update(QueryBuilder $query, int $id,array $data):bool {
        $data = only($data,['username','email','password']);
        $data['password'] = Hash::make($data['password']);
        return $query->table('users')
                     ->where('id', '=', $id)
                     ->update($data);
    }


    public static function findByEmail(QueryBuilder $query,string $email): array | bool {
        return $query->table('users')
                     ->where('email','=',$email)
                     ->first();
    }

    public static function findByUsername(QueryBuilder $query, string $username) : array | bool {
        return $query->table('users')
                     ->where('username','=',$username)
                     ->first();
    }

    public static function find(QueryBuilder $query, string $id) : array | bool {
        return $query->table('users')
                     ->where('id','=',$id)
                     ->first();
    }
}