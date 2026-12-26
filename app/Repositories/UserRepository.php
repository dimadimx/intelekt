<?php

namespace App\Repositories;

use App\User;
use App\Repositories\BaseRepository;

/**
 * Class UserRepository
 * @package App\Repositories
 * @version February 25, 2020, 8:42 am UTC
*/

class UserRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'email',
        'password',
        'api_user',
        'api_password',
        'api_gid',
        'api_uid',
        'price',
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return User::class;
    }

    public function findByEmail($email)
    {
        return $this->model->newQuery()
            ->where('email', $email)
            ->first();
    }

    public function updateApiToken(User $user, $token)
    {
        $user->forceFill([
            'api_token' => $token,
        ])->save();

        return $user;
    }
}
