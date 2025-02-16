<?php

class QueryBuilder{
    protected ?PDO $pdo = null;
    protected string $table ;
    protected array $whereConditions = [];
    protected array $bindings = [];
    protected ?PDOStatement $stmt = null;
    protected ?string $sqlStatement = null;

    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function executeDDL(string $sql ){
        $this->pdo->exec($sql);
    }

    public function update(array $data) : bool{
        $setClause = "";
        foreach($data as $field => $value){
            $param = ":update$field" .random_int(1,1000);
            $this->bindings[$param] = $value;
            $setClause .= "$field = $param, ";
        }

        $setClause = rtrim($setClause,", ");
        $this->sqlStatement = "UPDATE {$this->table} SET $setClause" .$this->bindWhereClause();

        $this->stmt = $this->pdo->prepare($this->sqlStatement);
        $res = $this->stmt->execute($this->bindings);
        $this->reset();
        return $res;
    }

    public function delete() : bool{
        $this->sqlStatement = "DELETE FROM {$this->table}" .$this->bindWhereClause();
        $this->stmt = $this->pdo->prepare($this->sqlStatement);
        $res = $this->stmt->execute($this->bindings);
        $this->reset();
        return $res;

    }

    public function insert(array $data) : bool{
        $keys = array_keys($data);
        $fields = "`" .implode("` , `", $keys) . "`";
        $placeholders = ":" .implode(", :",$keys);

        $sql = "INSERT INTO {$this->table} ($fields) VALUES($placeholders)";
        $this->stmt = $this->pdo->prepare($sql);
        return $this->stmt->execute($data);
    }

    public function table(string $tableName):self{
        $this->table = $tableName;
        return $this;
    }

    public function where(string $col,string $operator , string $value) :self{
        $param = ":$col" .random_int(1,1000);
        $this->whereConditions[] = "$col $operator $param";
        $this->bindings[$param] = $value;
        return $this;
    }

    public function select(string $fields = "*"): self{
        if($this->sqlStatement === null){
            $this->sqlStatement = "SELECT $fields FROM {$this->table}" .$this->bindWhereClause();
        }

        return $this;
    }

    public function get():array{
        $this->select();
        $this->stmt = $this->pdo->prepare($this->sqlStatement);
        $this->stmt->execute($this->bindings);

        $data = $this->stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->reset();
        return $data;
    }

    public function count():int{
        $this->select(" COUNT(*) as count ");
        $data = $this->get();
        return $data[0]["count"];
    }

    public function exists() :bool{
        $count = $this->count();
        return $count >= 1;
    }

    public function first():array|bool{
        $this->limit(0,1);
        $data = $this->get();
        return !empty($data) ? $data[0] : false;
    }

    public function limit(int $offset , int $limit):self{
        $this->select();
        $this->sqlStatement .= " LIMIT $offset, $limit";
        return $this;
    }

    protected function reset(){
        $this->sqlStatement = null;
        $this->bindings = [];
        $this->stmt = null;
        $this->whereConditions = [];
    }

    protected function bindWhereClause():string{
        if(empty($this->whereConditions)){
            return '';
        }

        return " WHERE " .implode(" AND ",$this->whereConditions);
    }

}