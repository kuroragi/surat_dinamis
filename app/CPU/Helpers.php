<?php

namespace App\CPU;

use App\Models\Config;
use Illuminate\Support\Str;

class Helpers
{
    public static function pengumumanStatus(){
        $lay = Config::where('type', 'pengumuman')->first();
        if($lay['value'] == 1){
            return true;
        }else{
            return false;
        }
    }

    public static function pengumumanKonten(){
        $lay = Config::where('type', 'pengumuman_value')->first();
        if($lay['value']){
            return asset($lay['value']);
        }else{
            return "";
        }
    }
    public static function getEnv(){
        $env = env('APP_ENV', 'production');
        return $env;
    }
    public static function get_settings($type)
    {
        // dd($type);
        $config = Config::where('type', $type)->first();

        return $config;
    }

    public static function getOptions()
    {
        $item = [
            'kelamin' => json_encode(["laki-laki", "perempuan"]),
            'agama' => json_encode(["islam", "katolik", "protestan", "hindu", "budha"]),
            'hari' => json_encode(["senin", "selasa", "rabu", "kamis", "jumat", "sabtu", "minggu"]),
            'hubungan_keluarga' => json_encode(["ayah", "ibu", "saudara"]),
            'status' => json_encode(["janda", "duda"]),
        ];

        return $item;
    }

    public static function ggenerateCode()
    {
        $code = Str::random(8);

        return $code;
    }
}
