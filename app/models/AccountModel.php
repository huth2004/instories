<?php

use App\Core\Model;
class AccountModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function tableFill()
    {
        return 'accounts';
    }
    public function fieldFill()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'account_id';
    }


}