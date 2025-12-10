<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LeverantModel extends Model
{
    public function sp_GetProductsByLeverancier($leverancierId)
    {
        return DB::select('CALL sp_GetProductsByLeverancier(?)', [$leverancierId]);
    }

    public function sp_GetLeverancierInfoById($leverancierId)
    {
        return DB::selectOne('CALL sp_GetLeverancierInfoById(?)', [$leverancierId]);
    }

    public function sp_AddProductLevering($productId, $aantal, $datumLevering)
    {
        return DB::selectOne('CALL sp_AddProductLevering(?, ?, ?)', [$productId, $aantal, $datumLevering]);
    }
}
