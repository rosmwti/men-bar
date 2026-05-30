<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class JWT extends BaseConfig
{
    public string $key = 'm4n4g3m3nt_b4r4ng_53cr3t_k3y_2024!';

    public string $algorithm = 'HS256';

    public int $expiration = 86400;

    public string $issuer = 'management-barang-app';
}
