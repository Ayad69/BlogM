<?php

namespace App\DAO;


 use Illuminate\Database\Eloquent\Collection;

 interface DAO
{

    /**
     * @param T $entity
     * @return T
     */
    public  function create($entity);

    /**
     * @return T|null
     */
    public  function findById(int $id);

    /**
     * @return array<T>
     */
    public  function findAll(): Collection;

    /**
     * @return bool
     */
    public function delete(int $id): bool;

    /**
     * @return T|null
     */
    public  function update(int $id, array $data) : object;
}
