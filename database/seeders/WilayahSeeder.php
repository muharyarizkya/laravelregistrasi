<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key constraints to allow safe truncation
        Schema::disableForeignKeyConstraints();
        DB::table('kelurahan')->truncate();
        DB::table('kecamatan')->truncate();
        DB::table('kabupaten')->truncate();
        DB::table('provinsi')->truncate();
        Schema::enableForeignKeyConstraints();

        // 34 Provinces of Indonesia with real regencies, districts, villages, and postal codes
        $dataWilayah = [
            '11' => [
                'nama' => 'Aceh',
                'kabupaten' => [
                    '11.71' => [
                        'nama' => 'Kota Banda Aceh',
                        'kecamatan' => [
                            '11.71.01' => [
                                'nama' => 'Baiturrahman',
                                'kelurahan' => [
                                    ['nama' => 'Kampung Baru', 'kode_pos' => '23242'],
                                    ['nama' => 'Neusu Aceh', 'kode_pos' => '23243'],
                                ]
                            ],
                            '11.71.02' => [
                                'nama' => 'Kuta Alam',
                                'kelurahan' => [
                                    ['nama' => 'Laksana', 'kode_pos' => '23122'],
                                    ['nama' => 'Peunayong', 'kode_pos' => '23122'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '12' => [
                'nama' => 'Sumatera Utara',
                'kabupaten' => [
                    '12.71' => [
                        'nama' => 'Kota Medan',
                        'kecamatan' => [
                            '12.71.01' => [
                                'nama' => 'Medan Petisah',
                                'kelurahan' => [
                                    ['nama' => 'Petisah Tengah', 'kode_pos' => '20111'],
                                    ['nama' => 'Sekip', 'kode_pos' => '20113'],
                                ]
                            ],
                            '12.71.02' => [
                                'nama' => 'Medan Baru',
                                'kelurahan' => [
                                    ['nama' => 'Padang Bulan', 'kode_pos' => '20155'],
                                    ['nama' => 'Merdeka', 'kode_pos' => '20154'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '13' => [
                'nama' => 'Sumatera Barat',
                'kabupaten' => [
                    '13.71' => [
                        'nama' => 'Kota Padang',
                        'kecamatan' => [
                            '13.71.01' => [
                                'nama' => 'Padang Barat',
                                'kelurahan' => [
                                    ['nama' => 'Belakang Tangsi', 'kode_pos' => '25111'],
                                    ['nama' => 'Olo', 'kode_pos' => '25117'],
                                ]
                            ],
                            '13.71.02' => [
                                'nama' => 'Padang Timur',
                                'kelurahan' => [
                                    ['nama' => 'Sawahan', 'kode_pos' => '25121'],
                                    ['nama' => 'Ganting', 'kode_pos' => '25125'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '14' => [
                'nama' => 'Riau',
                'kabupaten' => [
                    '14.71' => [
                        'nama' => 'Kota Pekanbaru',
                        'kecamatan' => [
                            '14.71.01' => [
                                'nama' => 'Pekanbaru Kota',
                                'kelurahan' => [
                                    ['nama' => 'Kota Tinggi', 'kode_pos' => '28112'],
                                    ['nama' => 'Sukaramai', 'kode_pos' => '28111'],
                                ]
                            ],
                            '14.71.02' => [
                                'nama' => 'Tampan',
                                'kelurahan' => [
                                    ['nama' => 'Sidomulyo Barat', 'kode_pos' => '28294'],
                                    ['nama' => 'Delima', 'kode_pos' => '28291'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '15' => [
                'nama' => 'Jambi',
                'kabupaten' => [
                    '15.71' => [
                        'nama' => 'Kota Jambi',
                        'kecamatan' => [
                            '15.71.01' => [
                                'nama' => 'Pasar Jambi',
                                'kelurahan' => [
                                    ['nama' => 'Beringin', 'kode_pos' => '36112'],
                                    ['nama' => 'Pasar Jambi', 'kode_pos' => '36113'],
                                ]
                            ],
                            '15.71.02' => [
                                'nama' => 'Telanaipura',
                                'kelurahan' => [
                                    ['nama' => 'Telanaipura', 'kode_pos' => '36122'],
                                    ['nama' => 'Buluran Kenali', 'kode_pos' => '36123'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '16' => [
                'nama' => 'Sumatera Selatan',
                'kabupaten' => [
                    '16.71' => [
                        'nama' => 'Kota Palembang',
                        'kecamatan' => [
                            '16.71.01' => [
                                'nama' => 'Bukit Kecil',
                                'kelurahan' => [
                                    ['nama' => '24 Ilir', 'kode_pos' => '30134'],
                                    ['nama' => 'Talang Semut', 'kode_pos' => '30135'],
                                ]
                            ],
                            '16.71.02' => [
                                'nama' => 'Ilir Timur I',
                                'kelurahan' => [
                                    ['nama' => '20 Ilir D-I', 'kode_pos' => '30126'],
                                    ['nama' => 'Cinde', 'kode_pos' => '30121'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '17' => [
                'nama' => 'Bengkulu',
                'kabupaten' => [
                    '17.71' => [
                        'nama' => 'Kota Bengkulu',
                        'kecamatan' => [
                            '17.71.01' => [
                                'nama' => 'Ratu Agung',
                                'kelurahan' => [
                                    ['nama' => 'Lempuing', 'kode_pos' => '38224'],
                                    ['nama' => 'Sawah Lebar', 'kode_pos' => '38228'],
                                ]
                            ],
                            '17.71.02' => [
                                'nama' => 'Muara Bangka Hulu',
                                'kelurahan' => [
                                    ['nama' => 'Bentiring', 'kode_pos' => '38119'],
                                    ['nama' => 'Rawa Makmur', 'kode_pos' => '38119'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '18' => [
                'nama' => 'Lampung',
                'kabupaten' => [
                    '18.71' => [
                        'nama' => 'Kota Bandar Lampung',
                        'kecamatan' => [
                            '18.71.01' => [
                                'nama' => 'Tanjung Karang Pusat',
                                'kelurahan' => [
                                    ['nama' => 'Durian Payung', 'kode_pos' => '35116'],
                                    ['nama' => 'Gotong Royong', 'kode_pos' => '35119'],
                                ]
                            ],
                            '18.71.02' => [
                                'nama' => 'Kedaton',
                                'kelurahan' => [
                                    ['nama' => 'Kedaton', 'kode_pos' => '35141'],
                                    ['nama' => 'Sidodadi', 'kode_pos' => '35142'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '19' => [
                'nama' => 'Kepulauan Bangka Belitung',
                'kabupaten' => [
                    '19.71' => [
                        'nama' => 'Kota Pangkal Pinang',
                        'kecamatan' => [
                            '19.71.01' => [
                                'nama' => 'Bukit Intan',
                                'kelurahan' => [
                                    ['nama' => 'Air Itam', 'kode_pos' => '33149'],
                                    ['nama' => 'Bacang', 'kode_pos' => '33148'],
                                ]
                            ],
                            '19.71.02' => [
                                'nama' => 'Gerunggang',
                                'kelurahan' => [
                                    ['nama' => 'Taman Bunga', 'kode_pos' => '33121'],
                                    ['nama' => 'Bukit Sari', 'kode_pos' => '33123'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '21' => [
                'nama' => 'Kepulauan Riau',
                'kabupaten' => [
                    '21.71' => [
                        'nama' => 'Kota Batam',
                        'kecamatan' => [
                            '21.71.01' => [
                                'nama' => 'Batam Kota',
                                'kelurahan' => [
                                    ['nama' => 'Belian', 'kode_pos' => '29464'],
                                    ['nama' => 'Teluk Tering', 'kode_pos' => '29461'],
                                ]
                            ],
                            '21.71.02' => [
                                'nama' => 'Lubuk Baja',
                                'kelurahan' => [
                                    ['nama' => 'Baloi Indah', 'kode_pos' => '29432'],
                                    ['nama' => 'Batu Selicin', 'kode_pos' => '29444'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '31' => [
                'nama' => 'DKI Jakarta',
                'kabupaten' => [
                    '31.74' => [
                        'nama' => 'Kota Jakarta Selatan',
                        'kecamatan' => [
                            '31.74.01' => [
                                'nama' => 'Cilandak',
                                'kelurahan' => [
                                    ['nama' => 'Cilandak Barat', 'kode_pos' => '12430'],
                                    ['nama' => 'Lebak Bulus', 'kode_pos' => '12440'],
                                    ['nama' => 'Pondok Labu', 'kode_pos' => '12450'],
                                    ['nama' => 'Gandaria Selatan', 'kode_pos' => '12420'],
                                ]
                            ],
                            '31.74.02' => [
                                'nama' => 'Kebayoran Baru',
                                'kelurahan' => [
                                    ['nama' => 'Melawai', 'kode_pos' => '12160'],
                                    ['nama' => 'Gandaria Utara', 'kode_pos' => '12140'],
                                    ['nama' => 'Senayan', 'kode_pos' => '12190'],
                                    ['nama' => 'Selong', 'kode_pos' => '12110'],
                                ]
                            ],
                            '31.74.03' => [
                                'nama' => 'Kebayoran Lama',
                                'kelurahan' => [
                                    ['nama' => 'Kebayoran Lama Utara', 'kode_pos' => '12240'],
                                    ['nama' => 'Kebayoran Lama Selatan', 'kode_pos' => '12240'],
                                    ['nama' => 'Pondok Indah', 'kode_pos' => '12310'],
                                ]
                            ]
                        ]
                    ],
                    '31.71' => [
                        'nama' => 'Kota Jakarta Pusat',
                        'kecamatan' => [
                            '31.71.01' => [
                                'nama' => 'Menteng',
                                'kelurahan' => [
                                    ['nama' => 'Menteng', 'kode_pos' => '10310'],
                                    ['nama' => 'Cikini', 'kode_pos' => '10330'],
                                    ['nama' => 'Gondangdia', 'kode_pos' => '10350'],
                                ]
                            ],
                            '31.71.02' => [
                                'nama' => 'Kemayoran',
                                'kelurahan' => [
                                    ['nama' => 'Kemayoran', 'kode_pos' => '10620'],
                                    ['nama' => 'Gunung Sahari Selatan', 'kode_pos' => '10610'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '32' => [
                'nama' => 'Jawa Barat',
                'kabupaten' => [
                    '32.73' => [
                        'nama' => 'Kota Bandung',
                        'kecamatan' => [
                            '32.73.01' => [
                                'nama' => 'Andir',
                                'kelurahan' => [
                                    ['nama' => 'Campaka', 'kode_pos' => '40184'],
                                    ['nama' => 'Garuda', 'kode_pos' => '40184'],
                                    ['nama' => 'Dungus Cariang', 'kode_pos' => '40183'],
                                    ['nama' => 'Maleber', 'kode_pos' => '40184'],
                                    ['nama' => 'Ciroyom', 'kode_pos' => '40182'],
                                    ['nama' => 'Kebon Jeruk', 'kode_pos' => '40181'],
                                ]
                            ],
                            '32.73.02' => [
                                'nama' => 'Coblong',
                                'kelurahan' => [
                                    ['nama' => 'Dago', 'kode_pos' => '40135'],
                                    ['nama' => 'Sadang Serang', 'kode_pos' => '40133'],
                                    ['nama' => 'Sekeloa', 'kode_pos' => '40134'],
                                    ['nama' => 'Lebak Siliwangi', 'kode_pos' => '40132'],
                                    ['nama' => 'Cipaganti', 'kode_pos' => '40131'],
                                    ['nama' => 'Lebakgede', 'kode_pos' => '40132'],
                                ]
                            ],
                            '32.73.03' => [
                                'nama' => 'Lengkong',
                                'kelurahan' => [
                                    ['nama' => 'Malabar', 'kode_pos' => '40262'],
                                    ['nama' => 'Cikawao', 'kode_pos' => '40261'],
                                    ['nama' => 'Paledang', 'kode_pos' => '40261'],
                                    ['nama' => 'Burangrang', 'kode_pos' => '40262'],
                                    ['nama' => 'Cijagra', 'kode_pos' => '40265'],
                                    ['nama' => 'Turangga', 'kode_pos' => '40264'],
                                ]
                            ],
                            '32.73.04' => [
                                'nama' => 'Cicendo',
                                'kelurahan' => [
                                    ['nama' => 'Arjuna', 'kode_pos' => '40172'],
                                    ['nama' => 'Husen Sastranegara', 'kode_pos' => '40174'],
                                    ['nama' => 'Pajajaran', 'kode_pos' => '40173'],
                                    ['nama' => 'Pasirkaliki', 'kode_pos' => '40171'],
                                    ['nama' => 'Pamoyanan', 'kode_pos' => '40173'],
                                    ['nama' => 'Sukuraja', 'kode_pos' => '40175'],
                                ]
                            ]
                        ]
                    ],
                    '32.71' => [
                        'nama' => 'Kota Bogor',
                        'kecamatan' => [
                            '32.71.01' => [
                                'nama' => 'Bogor Timur',
                                'kelurahan' => [
                                    ['nama' => 'Baranangsiang', 'kode_pos' => '16143'],
                                    ['nama' => 'Katulampa', 'kode_pos' => '16144'],
                                    ['nama' => 'Sindangrasa', 'kode_pos' => '16145'],
                                    ['nama' => 'Tajur', 'kode_pos' => '16141'],
                                    ['nama' => 'Sukasari', 'kode_pos' => '16142'],
                                ]
                            ],
                            '32.71.02' => [
                                'nama' => 'Bogor Tengah',
                                'kelurahan' => [
                                    ['nama' => 'Babakan', 'kode_pos' => '16128'],
                                    ['nama' => 'Pabaton', 'kode_pos' => '16121'],
                                    ['nama' => 'Paledang', 'kode_pos' => '16122'],
                                    ['nama' => 'Panaragan', 'kode_pos' => '16125'],
                                    ['nama' => 'Sempur', 'kode_pos' => '16129'],
                                ]
                            ]
                        ]
                    ],
                    '32.75' => [
                        'nama' => 'Kota Bekasi',
                        'kecamatan' => [
                            '32.75.01' => [
                                'nama' => 'Bekasi Barat',
                                'kelurahan' => [
                                    ['nama' => 'Bintara', 'kode_pos' => '17134'],
                                    ['nama' => 'Bintara Jaya', 'kode_pos' => '17136'],
                                    ['nama' => 'Jakasampurna', 'kode_pos' => '17145'],
                                    ['nama' => 'Kranji', 'kode_pos' => '17135'],
                                    ['nama' => 'Kota Baru', 'kode_pos' => '17133'],
                                ]
                            ]
                        ]
                    ],
                    '32.76' => [
                        'nama' => 'Kota Depok',
                        'kecamatan' => [
                            '32.76.01' => [
                                'nama' => 'Pancoran Mas',
                                'kelurahan' => [
                                    ['nama' => 'Depok', 'kode_pos' => '16431'],
                                    ['nama' => 'Depok Jaya', 'kode_pos' => '16432'],
                                    ['nama' => 'Mampang', 'kode_pos' => '16433'],
                                    ['nama' => 'Pancoran Mas', 'kode_pos' => '16436'],
                                ]
                            ]
                        ]
                    ],
                    '32.04' => [
                        'nama' => 'Kabupaten Bandung',
                        'kecamatan' => [
                            '32.04.01' => [
                                'nama' => 'Soreang',
                                'kelurahan' => [
                                    ['nama' => 'Soreang', 'kode_pos' => '40911'],
                                    ['nama' => 'Sekarwangi', 'kode_pos' => '40911'],
                                    ['nama' => 'Panyirapan', 'kode_pos' => '40915'],
                                    ['nama' => 'Sadu', 'kode_pos' => '40913'],
                                ]
                            ]
                        ]
                    ],
                    '32.05' => [
                        'nama' => 'Kabupaten Garut',
                        'kecamatan' => [
                            '32.05.01' => [
                                'nama' => 'Garut Kota',
                                'kelurahan' => [
                                    ['nama' => 'Cimuncang', 'kode_pos' => '44111'],
                                    ['nama' => 'Regol', 'kode_pos' => '44114'],
                                    ['nama' => 'Paminggir', 'kode_pos' => '44118'],
                                    ['nama' => 'Kota Wetan', 'kode_pos' => '44111'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '33' => [
                'nama' => 'Jawa Tengah',
                'kabupaten' => [
                    '33.74' => [
                        'nama' => 'Kota Semarang',
                        'kecamatan' => [
                            '33.74.01' => [
                                'nama' => 'Semarang Tengah',
                                'kelurahan' => [
                                    ['nama' => 'Sekayu', 'kode_pos' => '50132'],
                                    ['nama' => 'Miroto', 'kode_pos' => '50134'],
                                ]
                            ],
                            '33.74.02' => [
                                'nama' => 'Semarang Barat',
                                'kelurahan' => [
                                    ['nama' => 'Krobokan', 'kode_pos' => '50141'],
                                    ['nama' => 'Manyaran', 'kode_pos' => '50147'],
                                ]
                            ]
                        ]
                    ],
                    '33.01' => [
                        'nama' => 'Kabupaten Cilacap',
                        'kecamatan' => [
                            '33.01.01' => [
                                'nama' => 'Cilacap Selatan',
                                'kelurahan' => [
                                    ['nama' => 'Sidakaya', 'kode_pos' => '53211'],
                                    ['nama' => 'Tambakreja', 'kode_pos' => '53213'],
                                ]
                            ],
                            '33.01.02' => [
                                'nama' => 'Cilacap Tengah',
                                'kelurahan' => [
                                    ['nama' => 'Lomanis', 'kode_pos' => '53221'],
                                    ['nama' => 'Donan', 'kode_pos' => '53222'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '34' => [
                'nama' => 'DI Yogyakarta',
                'kabupaten' => [
                    '34.71' => [
                        'nama' => 'Kota Yogyakarta',
                        'kecamatan' => [
                            '34.71.01' => [
                                'nama' => 'Danurejan',
                                'kelurahan' => [
                                    ['nama' => 'Bausasran', 'kode_pos' => '55211'],
                                    ['nama' => 'Tegal Panggung', 'kode_pos' => '55212'],
                                    ['nama' => 'Lempuyangan', 'kode_pos' => '55213'],
                                ]
                            ],
                            '34.71.02' => [
                                'nama' => 'Umbulharjo',
                                'kelurahan' => [
                                    ['nama' => 'Pandeyan', 'kode_pos' => '55161'],
                                    ['nama' => 'Sorosutan', 'kode_pos' => '55162'],
                                ]
                            ]
                        ]
                    ],
                    '34.04' => [
                        'nama' => 'Kabupaten Sleman',
                        'kecamatan' => [
                            '34.04.01' => [
                                'nama' => 'Depok',
                                'kelurahan' => [
                                    ['nama' => 'Caturtunggal', 'kode_pos' => '55281'],
                                    ['nama' => 'Condongcatur', 'kode_pos' => '55283'],
                                ]
                            ],
                            '34.04.02' => [
                                'nama' => 'Mlati',
                                'kelurahan' => [
                                    ['nama' => 'Sinduadi', 'kode_pos' => '55284'],
                                    ['nama' => 'Sendangadi', 'kode_pos' => '55285'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '35' => [
                'nama' => 'Jawa Timur',
                'kabupaten' => [
                    '35.78' => [
                        'nama' => 'Kota Surabaya',
                        'kecamatan' => [
                            '35.78.01' => [
                                'nama' => 'Gubeng',
                                'kelurahan' => [
                                    ['nama' => 'Gubeng', 'kode_pos' => '60281'],
                                    ['nama' => 'Airlangga', 'kode_pos' => '60286'],
                                ]
                            ],
                            '35.78.02' => [
                                'nama' => 'Wonokromo',
                                'kelurahan' => [
                                    ['nama' => 'Darmo', 'kode_pos' => '60241'],
                                    ['nama' => 'Sawunggaling', 'kode_pos' => '60242'],
                                ]
                            ],
                            '35.78.03' => [
                                'nama' => 'Tegalsari',
                                'kelurahan' => [
                                    ['nama' => 'Tegalsari', 'kode_pos' => '60262'],
                                    ['nama' => 'Kedungdoro', 'kode_pos' => '60261'],
                                ]
                            ]
                        ]
                    ],
                    '35.73' => [
                        'nama' => 'Kota Malang',
                        'kecamatan' => [
                            '35.73.01' => [
                                'nama' => 'Klojen',
                                'kelurahan' => [
                                    ['nama' => 'Kauman', 'kode_pos' => '65119'],
                                    ['nama' => 'Kiduldalem', 'kode_pos' => '65119'],
                                ]
                            ],
                            '35.73.02' => [
                                'nama' => 'Lowokwaru',
                                'kelurahan' => [
                                    ['nama' => 'Lowokwaru', 'kode_pos' => '65141'],
                                    ['nama' => 'Dinoyo', 'kode_pos' => '65144'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '36' => [
                'nama' => 'Banten',
                'kabupaten' => [
                    '36.71' => [
                        'nama' => 'Kota Tangerang',
                        'kecamatan' => [
                            '36.71.01' => [
                                'nama' => 'Tangerang',
                                'kelurahan' => [
                                    ['nama' => 'Babakan', 'kode_pos' => '15118'],
                                    ['nama' => 'Sukasari', 'kode_pos' => '15111'],
                                ]
                            ],
                            '36.71.02' => [
                                'nama' => 'Cipondoh',
                                'kelurahan' => [
                                    ['nama' => 'Cipondoh', 'kode_pos' => '15148'],
                                    ['nama' => 'Poris Plawad', 'kode_pos' => '15141'],
                                ]
                            ]
                        ]
                    ],
                    '36.74' => [
                        'nama' => 'Kota Tangerang Selatan',
                        'kecamatan' => [
                            '36.74.01' => [
                                'nama' => 'Ciputat',
                                'kelurahan' => [
                                    ['nama' => 'Ciputat', 'kode_pos' => '15411'],
                                    ['nama' => 'Cipayung', 'kode_pos' => '15411'],
                                ]
                            ],
                            '36.74.02' => [
                                'nama' => 'Pamulang',
                                'kelurahan' => [
                                    ['nama' => 'Pamulang Barat', 'kode_pos' => '15417'],
                                    ['nama' => 'Pamulang Timur', 'kode_pos' => '15417'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '51' => [
                'nama' => 'Bali',
                'kabupaten' => [
                    '51.71' => [
                        'nama' => 'Kota Denpasar',
                        'kecamatan' => [
                            '51.71.01' => [
                                'nama' => 'Denpasar Barat',
                                'kelurahan' => [
                                    ['nama' => 'Pemecutan', 'kode_pos' => '80112'],
                                    ['nama' => 'Dauh Puri', 'kode_pos' => '80113'],
                                ]
                            ],
                            '51.71.02' => [
                                'nama' => 'Denpasar Timur',
                                'kelurahan' => [
                                    ['nama' => 'Kesiman', 'kode_pos' => '80237'],
                                    ['nama' => 'Sumerta', 'kode_pos' => '80239'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '52' => [
                'nama' => 'Nusa Tenggara Barat',
                'kabupaten' => [
                    '52.71' => [
                        'nama' => 'Kota Mataram',
                        'kecamatan' => [
                            '52.71.01' => [
                                'nama' => 'Mataram',
                                'kelurahan' => [
                                    ['nama' => 'Mataram Barat', 'kode_pos' => '83121'],
                                    ['nama' => 'Pagutan', 'kode_pos' => '83127'],
                                ]
                            ],
                            '52.71.02' => [
                                'nama' => 'Ampenan',
                                'kelurahan' => [
                                    ['nama' => 'Ampenan Tengah', 'kode_pos' => '83111'],
                                    ['nama' => 'Banjar', 'kode_pos' => '83115'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '53' => [
                'nama' => 'Nusa Tenggara Timur',
                'kabupaten' => [
                    '53.71' => [
                        'nama' => 'Kota Kupang',
                        'kecamatan' => [
                            '53.71.01' => [
                                'nama' => 'Alak',
                                'kelurahan' => [
                                    ['nama' => 'Alak', 'kode_pos' => '85231'],
                                    ['nama' => 'Namosain', 'kode_pos' => '85232'],
                                ]
                            ],
                            '53.71.02' => [
                                'nama' => 'Oebobo',
                                'kelurahan' => [
                                    ['nama' => 'Oebobo', 'kode_pos' => '85111'],
                                    ['nama' => 'Fatululi', 'kode_pos' => '85111'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '61' => [
                'nama' => 'Kalimantan Barat',
                'kabupaten' => [
                    '61.71' => [
                        'nama' => 'Kota Pontianak',
                        'kecamatan' => [
                            '61.71.01' => [
                                'nama' => 'Pontianak Kota',
                                'kelurahan' => [
                                    ['nama' => 'Mariana', 'kode_pos' => '78112'],
                                    ['nama' => 'Tengah', 'kode_pos' => '78111'],
                                ]
                            ],
                            '61.71.02' => [
                                'nama' => 'Pontianak Selatan',
                                'kelurahan' => [
                                    ['nama' => 'Akcaya', 'kode_pos' => '78121'],
                                    ['nama' => 'Benua Melayu Darat', 'kode_pos' => '78122'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '62' => [
                'nama' => 'Kalimantan Tengah',
                'kabupaten' => [
                    '62.71' => [
                        'nama' => 'Kota Palangkaraya',
                        'kecamatan' => [
                            '62.71.01' => [
                                'nama' => 'Pahandut',
                                'kelurahan' => [
                                    ['nama' => 'Pahandut', 'kode_pos' => '73111'],
                                    ['nama' => 'Panarung', 'kode_pos' => '73111'],
                                ]
                            ],
                            '62.71.02' => [
                                'nama' => 'Jekan Raya',
                                'kelurahan' => [
                                    ['nama' => 'Menteng', 'kode_pos' => '73112'],
                                    ['nama' => 'Palangka', 'kode_pos' => '73112'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '63' => [
                'nama' => 'Kalimantan Selatan',
                'kabupaten' => [
                    '63.71' => [
                        'nama' => 'Kota Banjarmasin',
                        'kecamatan' => [
                            '63.71.01' => [
                                'nama' => 'Banjarmasin Tengah',
                                'kelurahan' => [
                                    ['nama' => 'Kertak Baru Ilir', 'kode_pos' => '70111'],
                                    ['nama' => 'Mawar', 'kode_pos' => '70114'],
                                ]
                            ],
                            '63.71.02' => [
                                'nama' => 'Banjarmasin Utara',
                                'kelurahan' => [
                                    ['nama' => 'Alalak Utara', 'kode_pos' => '70125'],
                                    ['nama' => 'Sungai Miai', 'kode_pos' => '70123'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '64' => [
                'nama' => 'Kalimantan Timur',
                'kabupaten' => [
                    '64.71' => [
                        'nama' => 'Kota Balikpapan',
                        'kecamatan' => [
                            '64.71.01' => [
                                'nama' => 'Balikpapan Kota',
                                'kelurahan' => [
                                    ['nama' => 'Klandasan Ulu', 'kode_pos' => '76112'],
                                    ['nama' => 'Klandasan Ilir', 'kode_pos' => '76113'],
                                ]
                            ],
                            '64.71.02' => [
                                'nama' => 'Balikpapan Utara',
                                'kelurahan' => [
                                    ['nama' => 'Gunung Samarinda', 'kode_pos' => '76125'],
                                    ['nama' => 'Muara Rapak', 'kode_pos' => '76125'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '65' => [
                'nama' => 'Kalimantan Utara',
                'kabupaten' => [
                    '65.71' => [
                        'nama' => 'Kota Tarakan',
                        'kecamatan' => [
                            '65.71.01' => [
                                'nama' => 'Tarakan Tengah',
                                'kelurahan' => [
                                    ['nama' => 'Pamusian', 'kode_pos' => '77111'],
                                    ['nama' => 'Selumit', 'kode_pos' => '77114'],
                                ]
                            ],
                            '65.71.02' => [
                                'nama' => 'Tarakan Barat',
                                'kelurahan' => [
                                    ['nama' => 'Karang Anyar', 'kode_pos' => '77111'],
                                    ['nama' => 'Karang Balik', 'kode_pos' => '77112'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '71' => [
                'nama' => 'Sulawesi Utara',
                'kabupaten' => [
                    '71.71' => [
                        'nama' => 'Kota Manado',
                        'kecamatan' => [
                            '71.71.01' => [
                                'nama' => 'Wenang',
                                'kelurahan' => [
                                    ['nama' => 'Wenang Utara', 'kode_pos' => '95111'],
                                    ['nama' => 'Calaca', 'kode_pos' => '95111'],
                                    ['nama' => 'Wenang Selatan', 'kode_pos' => '95111'],
                                    ['nama' => 'Istiqlal', 'kode_pos' => '95111'],
                                    ['nama' => 'Komo Luar', 'kode_pos' => '95111'],
                                    ['nama' => 'Lawangirung', 'kode_pos' => '95111'],
                                    ['nama' => 'Mahakeret Barat', 'kode_pos' => '95112'],
                                    ['nama' => 'Mahakeret Timur', 'kode_pos' => '95112'],
                                ]
                            ],
                            '71.71.02' => [
                                'nama' => 'Malalayang',
                                'kelurahan' => [
                                    ['nama' => 'Malalayang Satu', 'kode_pos' => '95115'],
                                    ['nama' => 'Malalayang Satu Barat', 'kode_pos' => '95115'],
                                    ['nama' => 'Malalayang Satu Timur', 'kode_pos' => '95115'],
                                    ['nama' => 'Malalayang Dua', 'kode_pos' => '95115'],
                                    ['nama' => 'Bahu', 'kode_pos' => '95115'],
                                    ['nama' => 'Kleak', 'kode_pos' => '95115'],
                                    ['nama' => 'Batu Kota', 'kode_pos' => '95115'],
                                ]
                            ],
                            '71.71.03' => [
                                'nama' => 'Sario',
                                'kelurahan' => [
                                    ['nama' => 'Sario', 'kode_pos' => '95114'],
                                    ['nama' => 'Sario Kotabaru', 'kode_pos' => '95114'],
                                    ['nama' => 'Sario Utara', 'kode_pos' => '95114'],
                                    ['nama' => 'Sario Tumpaan', 'kode_pos' => '95114'],
                                    ['nama' => 'Ranotana', 'kode_pos' => '95116'],
                                ]
                            ]
                        ]
                    ],
                    '71.72' => [
                        'nama' => 'Kota Bitung',
                        'kecamatan' => [
                            '71.72.01' => [
                                'nama' => 'Maesa',
                                'kelurahan' => [
                                    ['nama' => 'Bitung Barat Satu', 'kode_pos' => '95521'],
                                    ['nama' => 'Bitung Barat Dua', 'kode_pos' => '95521'],
                                    ['nama' => 'Bitung Tengah', 'kode_pos' => '95521'],
                                    ['nama' => 'Bitung Timur', 'kode_pos' => '95521'],
                                ]
                            ],
                            '71.72.02' => [
                                'nama' => 'Madidir',
                                'kelurahan' => [
                                    ['nama' => 'Madidir Ure', 'kode_pos' => '95541'],
                                    ['nama' => 'Madidir Weru', 'kode_pos' => '95541'],
                                    ['nama' => 'Wangurer Timur', 'kode_pos' => '95542'],
                                ]
                            ]
                        ]
                    ],
                    '71.02' => [
                        'nama' => 'Kabupaten Minahasa',
                        'kecamatan' => [
                            '71.02.01' => [
                                'nama' => 'Tondano Barat',
                                'kelurahan' => [
                                    ['nama' => 'Wawalintouan', 'kode_pos' => '95611'],
                                    ['nama' => 'Tuutu', 'kode_pos' => '95612'],
                                    ['nama' => 'Roong', 'kode_pos' => '95613'],
                                    ['nama' => 'Rinegetan', 'kode_pos' => '95614'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '72' => [
                'nama' => 'Sulawesi Tengah',
                'kabupaten' => [
                    '72.71' => [
                        'nama' => 'Kota Palu',
                        'kecamatan' => [
                            '72.71.01' => [
                                'nama' => 'Palu Timur',
                                'kelurahan' => [
                                    ['nama' => 'Besusu Tengah', 'kode_pos' => '94111'],
                                    ['nama' => 'Besusu Timur', 'kode_pos' => '94112'],
                                    ['nama' => 'Besusu Barat', 'kode_pos' => '94111'],
                                    ['nama' => 'Lolu Utara', 'kode_pos' => '94111'],
                                    ['nama' => 'Lolu Selatan', 'kode_pos' => '94112'],
                                ]
                            ],
                            '72.71.02' => [
                                'nama' => 'Palu Barat',
                                'kelurahan' => [
                                    ['nama' => 'Lere', 'kode_pos' => '94111'],
                                    ['nama' => 'Siranindi', 'kode_pos' => '94111'],
                                    ['nama' => 'Kamonji', 'kode_pos' => '94111'],
                                    ['nama' => 'Balaroa', 'kode_pos' => '94111'],
                                    ['nama' => 'Ujuna', 'kode_pos' => '94111'],
                                ]
                            ],
                            '72.71.03' => [
                                'nama' => 'Palu Selatan',
                                'kelurahan' => [
                                    ['nama' => 'Birobuli Utara', 'kode_pos' => '94121'],
                                    ['nama' => 'Birobuli Selatan', 'kode_pos' => '94121'],
                                    ['nama' => 'Tatura Utara', 'kode_pos' => '94122'],
                                    ['nama' => 'Tatura Selatan', 'kode_pos' => '94122'],
                                ]
                            ]
                        ]
                    ],
                    '72.02' => [
                        'nama' => 'Kabupaten Poso',
                        'kecamatan' => [
                            '72.02.01' => [
                                'nama' => 'Poso Kota',
                                'kelurahan' => [
                                    ['nama' => 'Gebang Rejo', 'kode_pos' => '94611'],
                                    ['nama' => 'Kayamanya', 'kode_pos' => '94612'],
                                    ['nama' => 'Moengko Baru', 'kode_pos' => '94613'],
                                ]
                            ]
                        ]
                    ],
                    '72.03' => [
                        'nama' => 'Kabupaten Donggala',
                        'kecamatan' => [
                            '72.03.01' => [
                                'nama' => 'Banawa',
                                'kelurahan' => [
                                    ['nama' => 'Boya', 'kode_pos' => '94351'],
                                    ['nama' => 'Ganti', 'kode_pos' => '94351'],
                                    ['nama' => 'Kabonga Besar', 'kode_pos' => '94352'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '73' => [
                'nama' => 'Sulawesi Selatan',
                'kabupaten' => [
                    '73.71' => [
                        'nama' => 'Kota Makassar',
                        'kecamatan' => [
                            '73.71.01' => [
                                'nama' => 'Rappocini',
                                'kelurahan' => [
                                    ['nama' => 'Rappocini', 'kode_pos' => '90222'],
                                    ['nama' => 'Banta-Bantaeng', 'kode_pos' => '90222'],
                                    ['nama' => 'Ballaparang', 'kode_pos' => '90222'],
                                    ['nama' => 'Karunrung', 'kode_pos' => '90222'],
                                    ['nama' => 'Kassi-Kassi', 'kode_pos' => '90222'],
                                    ['nama' => 'Mapala', 'kode_pos' => '90222'],
                                    ['nama' => 'Minasa Upa', 'kode_pos' => '90221'],
                                    ['nama' => 'Tidung', 'kode_pos' => '90222'],
                                ]
                            ],
                            '73.71.02' => [
                                'nama' => 'Panakkukang',
                                'kelurahan' => [
                                    ['nama' => 'Masale', 'kode_pos' => '90231'],
                                    ['nama' => 'Pandang', 'kode_pos' => '90231'],
                                    ['nama' => 'Paropo', 'kode_pos' => '90233'],
                                    ['nama' => 'Pampang', 'kode_pos' => '90231'],
                                    ['nama' => 'Karampuang', 'kode_pos' => '90231'],
                                    ['nama' => 'Sinrijala', 'kode_pos' => '90231'],
                                    ['nama' => 'Tello Baru', 'kode_pos' => '90233'],
                                    ['nama' => 'Panaikang', 'kode_pos' => '90231'],
                                ]
                            ],
                            '73.71.03' => [
                                'nama' => 'Tamalate',
                                'kelurahan' => [
                                    ['nama' => 'Jongaya', 'kode_pos' => '90223'],
                                    ['nama' => 'Pa\'baeng-Baeng', 'kode_pos' => '90223'],
                                    ['nama' => 'Parang Tambung', 'kode_pos' => '90224'],
                                    ['nama' => 'Maccini Sombala', 'kode_pos' => '90224'],
                                    ['nama' => 'Mangasa', 'kode_pos' => '90221'],
                                    ['nama' => 'Mannuruki', 'kode_pos' => '90221'],
                                ]
                            ],
                            '73.71.04' => [
                                'nama' => 'Biringkanaya',
                                'kelurahan' => [
                                    ['nama' => 'Daya', 'kode_pos' => '90241'],
                                    ['nama' => 'Paccerakkang', 'kode_pos' => '90242'],
                                    ['nama' => 'Pai', 'kode_pos' => '90242'],
                                    ['nama' => 'Sudiang', 'kode_pos' => '90242'],
                                    ['nama' => 'Sudiang Raya', 'kode_pos' => '90242'],
                                    ['nama' => 'Untia', 'kode_pos' => '90245'],
                                ]
                            ],
                            '73.71.05' => [
                                'nama' => 'Tallo',
                                'kelurahan' => [
                                    ['nama' => 'Tallo', 'kode_pos' => '90215'],
                                    ['nama' => 'Lakkang', 'kode_pos' => '90215'],
                                    ['nama' => 'Suangga', 'kode_pos' => '90211'],
                                    ['nama' => 'Rappokalling', 'kode_pos' => '90211'],
                                    ['nama' => 'Buloa', 'kode_pos' => '90215'],
                                    ['nama' => 'Lembo', 'kode_pos' => '90215'],
                                ]
                            ],
                            '73.71.06' => [
                                'nama' => 'Ujung Pandang',
                                'kelurahan' => [
                                    ['nama' => 'Baru', 'kode_pos' => '90111'],
                                    ['nama' => 'Maloku', 'kode_pos' => '90112'],
                                    ['nama' => 'Mangkura', 'kode_pos' => '90113'],
                                    ['nama' => 'Lajangiru', 'kode_pos' => '90114'],
                                    ['nama' => 'Sawerigading', 'kode_pos' => '90115'],
                                    ['nama' => 'Pisang Selatan', 'kode_pos' => '90114'],
                                ]
                            ],
                            '73.71.07' => [
                                'nama' => 'Mamajang',
                                'kelurahan' => [
                                    ['nama' => 'Mamajang Dalam', 'kode_pos' => '90132'],
                                    ['nama' => 'Mamajang Luar', 'kode_pos' => '90132'],
                                    ['nama' => 'Sambung Jawa', 'kode_pos' => '90134'],
                                    ['nama' => 'Karang Anyar', 'kode_pos' => '90134'],
                                    ['nama' => 'Labuang Baji', 'kode_pos' => '90132'],
                                ]
                            ],
                            '73.71.08' => [
                                'nama' => 'Mariso',
                                'kelurahan' => [
                                    ['nama' => 'Mariso', 'kode_pos' => '90121'],
                                    ['nama' => 'Lette', 'kode_pos' => '90122'],
                                    ['nama' => 'Panambungan', 'kode_pos' => '90123'],
                                    ['nama' => 'Bontorannu', 'kode_pos' => '90124'],
                                    ['nama' => 'Kampung Buyang', 'kode_pos' => '90121'],
                                ]
                            ]
                        ]
                    ],
                    '73.06' => [
                        'nama' => 'Kabupaten Gowa',
                        'kecamatan' => [
                            '73.06.01' => [
                                'nama' => 'Somba Opu',
                                'kelurahan' => [
                                    ['nama' => 'Batangkaluku', 'kode_pos' => '92111'],
                                    ['nama' => 'Tombolo', 'kode_pos' => '92111'],
                                    ['nama' => 'Sungguminasa', 'kode_pos' => '92111'],
                                    ['nama' => 'Kalegowa', 'kode_pos' => '92115'],
                                    ['nama' => 'Katangka', 'kode_pos' => '92114'],
                                    ['nama' => 'Bonto-Bontoa', 'kode_pos' => '92112'],
                                    ['nama' => 'Romangpolong', 'kode_pos' => '92111'],
                                    ['nama' => 'Tamarunang', 'kode_pos' => '92111'],
                                    ['nama' => 'Samata', 'kode_pos' => '92111'],
                                ]
                            ],
                            '73.06.02' => [
                                'nama' => 'Pallangga',
                                'kelurahan' => [
                                    ['nama' => 'Pallangga', 'kode_pos' => '92161'],
                                    ['nama' => 'Mangalli', 'kode_pos' => '92161'],
                                    ['nama' => 'Jenetallasa', 'kode_pos' => '92161'],
                                    ['nama' => 'Tetebatu', 'kode_pos' => '92161'],
                                    ['nama' => 'Kampili', 'kode_pos' => '92161'],
                                    ['nama' => 'Bontoala', 'kode_pos' => '92161'],
                                ]
                            ],
                            '73.06.03' => [
                                'nama' => 'Barombong',
                                'kelurahan' => [
                                    ['nama' => 'Kanjilo', 'kode_pos' => '92152'],
                                    ['nama' => 'Lembang Parang', 'kode_pos' => '92152'],
                                    ['nama' => 'Moncobalang', 'kode_pos' => '92152'],
                                    ['nama' => 'Tinggimae', 'kode_pos' => '92152'],
                                ]
                            ]
                        ]
                    ],
                    '73.09' => [
                        'nama' => 'Kabupaten Maros',
                        'kecamatan' => [
                            '73.09.01' => [
                                'nama' => 'Turikale',
                                'kelurahan' => [
                                    ['nama' => 'Turikale', 'kode_pos' => '90511'],
                                    ['nama' => 'Taroada', 'kode_pos' => '90511'],
                                    ['nama' => 'Pettuadae', 'kode_pos' => '90511'],
                                    ['nama' => 'Raya', 'kode_pos' => '90511'],
                                    ['nama' => 'Alliritengae', 'kode_pos' => '90511'],
                                    ['nama' => 'Boribellaya', 'kode_pos' => '90511'],
                                ]
                            ],
                            '73.09.02' => [
                                'nama' => 'Mandai',
                                'kelurahan' => [
                                    ['nama' => 'Bontoa', 'kode_pos' => '90552'],
                                    ['nama' => 'Tenrigangkae', 'kode_pos' => '90552'],
                                    ['nama' => 'Baju Bodoa', 'kode_pos' => '90552'],
                                    ['nama' => 'Hasanuddin', 'kode_pos' => '90552'],
                                ]
                            ],
                            '73.09.03' => [
                                'nama' => 'Bantimurung',
                                'kelurahan' => [
                                    ['nama' => 'Kalabbirang', 'kode_pos' => '90512'],
                                    ['nama' => 'Leang-Leang', 'kode_pos' => '90512'],
                                    ['nama' => 'Minasa Baji', 'kode_pos' => '90512'],
                                ]
                            ]
                        ]
                    ],
                    '73.08' => [
                        'nama' => 'Kabupaten Bone',
                        'kecamatan' => [
                            '73.08.01' => [
                                'nama' => 'Tanete Riattang',
                                'kelurahan' => [
                                    ['nama' => 'Watampone', 'kode_pos' => '92711'],
                                    ['nama' => 'Manurunge', 'kode_pos' => '92712'],
                                    ['nama' => 'Ta', 'kode_pos' => '92711'],
                                    ['nama' => 'Biru', 'kode_pos' => '92713'],
                                    ['nama' => 'Bukaka', 'kode_pos' => '92716'],
                                    ['nama' => 'Pappolo', 'kode_pos' => '92711'],
                                ]
                            ],
                            '73.08.02' => [
                                'nama' => 'Tanete Riattang Timur',
                                'kelurahan' => [
                                    ['nama' => 'Bajoe', 'kode_pos' => '92711'],
                                    ['nama' => 'Cellu', 'kode_pos' => '92711'],
                                    ['nama' => 'Lonrae', 'kode_pos' => '92711'],
                                    ['nama' => 'Waetuo', 'kode_pos' => '92711'],
                                ]
                            ],
                            '73.08.03' => [
                                'nama' => 'Tanete Riattang Barat',
                                'kelurahan' => [
                                    ['nama' => 'Macanang', 'kode_pos' => '92713'],
                                    ['nama' => 'Jeppe\'e', 'kode_pos' => '92714'],
                                    ['nama' => 'Bulu Tempe', 'kode_pos' => '92715'],
                                    ['nama' => 'Watang Palakka', 'kode_pos' => '92715'],
                                ]
                            ]
                        ]
                    ],
                    '73.72' => [
                        'nama' => 'Kota Parepare',
                        'kecamatan' => [
                            '73.72.01' => [
                                'nama' => 'Ujung',
                                'kelurahan' => [
                                    ['nama' => 'Mallusetasi', 'kode_pos' => '91111'],
                                    ['nama' => 'Labukkang', 'kode_pos' => '91111'],
                                    ['nama' => 'Ujung Sabbang', 'kode_pos' => '91111'],
                                    ['nama' => 'Lapadde', 'kode_pos' => '91112'],
                                ]
                            ],
                            '73.72.02' => [
                                'nama' => 'Soreang',
                                'kelurahan' => [
                                    ['nama' => 'Lakessi', 'kode_pos' => '91121'],
                                    ['nama' => 'Bukit Indah', 'kode_pos' => '91122'],
                                    ['nama' => 'Ujung Lare', 'kode_pos' => '91123'],
                                    ['nama' => 'Soreang', 'kode_pos' => '91124'],
                                ]
                            ],
                            '73.72.03' => [
                                'nama' => 'Bacukiki',
                                'kelurahan' => [
                                    ['nama' => 'Lompoe', 'kode_pos' => '91125'],
                                    ['nama' => 'Lemoe', 'kode_pos' => '91125'],
                                    ['nama' => 'Galung Maloang', 'kode_pos' => '91125'],
                                ]
                            ]
                        ]
                    ],
                    '73.02' => [
                        'nama' => 'Kabupaten Bulukumba',
                        'kecamatan' => [
                            '73.02.01' => [
                                'nama' => 'Ujung Bulu',
                                'kelurahan' => [
                                    ['nama' => 'Caile', 'kode_pos' => '92511'],
                                    ['nama' => 'Loka', 'kode_pos' => '92511'],
                                    ['nama' => 'Terang-Terang', 'kode_pos' => '92511'],
                                    ['nama' => 'Ela-Ela', 'kode_pos' => '92511'],
                                    ['nama' => 'Kalumeme', 'kode_pos' => '92511'],
                                    ['nama' => 'Kasimpureng', 'kode_pos' => '92511'],
                                ]
                            ],
                            '73.02.02' => [
                                'nama' => 'Gantarang',
                                'kelurahan' => [
                                    ['nama' => 'Jalanjang', 'kode_pos' => '92561'],
                                    ['nama' => 'Matekko', 'kode_pos' => '92561'],
                                    ['nama' => 'Bialo', 'kode_pos' => '92561'],
                                    ['nama' => 'Dampang', 'kode_pos' => '92561'],
                                ]
                            ]
                        ]
                    ],
                    '73.26' => [
                        'nama' => 'Kabupaten Toraja Utara',
                        'kecamatan' => [
                            '73.26.01' => [
                                'nama' => 'Rantepao',
                                'kelurahan' => [
                                    ['nama' => 'Rantepao', 'kode_pos' => '91831'],
                                    ['nama' => 'Pasele', 'kode_pos' => '91831'],
                                    ['nama' => 'Mentirotiku', 'kode_pos' => '91831'],
                                    ['nama' => 'Singki', 'kode_pos' => '91831'],
                                ]
                            ],
                            '73.26.02' => [
                                'nama' => 'Kesu',
                                'kelurahan' => [
                                    ['nama' => 'Ba\'tan', 'kode_pos' => '91835'],
                                    ['nama' => 'Pantanakan Lolo', 'kode_pos' => '91835'],
                                    ['nama' => 'Bonoran', 'kode_pos' => '91835'],
                                ]
                            ]
                        ]
                    ],
                    '73.17' => [
                        'nama' => 'Kabupaten Luwu',
                        'kecamatan' => [
                            '73.17.01' => [
                                'nama' => 'Belopa',
                                'kelurahan' => [
                                    ['nama' => 'Belopa', 'kode_pos' => '91994'],
                                    ['nama' => 'Tanamanai', 'kode_pos' => '91994'],
                                    ['nama' => 'Sabe', 'kode_pos' => '91994'],
                                    ['nama' => 'Bandoang', 'kode_pos' => '91994'],
                                ]
                            ],
                            '73.17.02' => [
                                'nama' => 'Belopa Utara',
                                'kelurahan' => [
                                    ['nama' => 'Senga Selatan', 'kode_pos' => '91994'],
                                    ['nama' => 'Pammanu', 'kode_pos' => '91994'],
                                ]
                            ]
                        ]
                    ],
                    '73.73' => [
                        'nama' => 'Kota Palopo',
                        'kecamatan' => [
                            '73.73.01' => [
                                'nama' => 'Wara',
                                'kelurahan' => [
                                    ['nama' => 'Dangerakko', 'kode_pos' => '91911'],
                                    ['nama' => 'Lagaligo', 'kode_pos' => '91911'],
                                    ['nama' => 'Amassangan', 'kode_pos' => '91911'],
                                    ['nama' => 'Boting', 'kode_pos' => '91911'],
                                    ['nama' => 'Tompotikka', 'kode_pos' => '91911'],
                                ]
                            ],
                            '73.73.02' => [
                                'nama' => 'Wara Utara',
                                'kelurahan' => [
                                    ['nama' => 'Luminda', 'kode_pos' => '91913'],
                                    ['nama' => 'Sabbamparu', 'kode_pos' => '91913'],
                                    ['nama' => 'Penggoli', 'kode_pos' => '91913'],
                                ]
                            ]
                        ]
                    ],
                    '73.13' => [
                        'nama' => 'Kabupaten Wajo',
                        'kecamatan' => [
                            '73.13.01' => [
                                'nama' => 'Tempe',
                                'kelurahan' => [
                                    ['nama' => 'Tempe', 'kode_pos' => '90911'],
                                    ['nama' => 'Teddaopu', 'kode_pos' => '90911'],
                                    ['nama' => 'Maddukelleng', 'kode_pos' => '90911'],
                                    ['nama' => 'Sitampae', 'kode_pos' => '90911'],
                                    ['nama' => 'Atakkae', 'kode_pos' => '90912'],
                                    ['nama' => 'Bulupabbulu', 'kode_pos' => '90911'],
                                    ['nama' => 'Cempalagi', 'kode_pos' => '90911'],
                                    ['nama' => 'Mattirotadae', 'kode_pos' => '90911'],
                                ]
                            ],
                            '73.13.02' => [
                                'nama' => 'Pammana',
                                'kelurahan' => [
                                    ['nama' => 'Pammana', 'kode_pos' => '90912'],
                                    ['nama' => 'Lempa', 'kode_pos' => '90912'],
                                    ['nama' => 'Abbanuange', 'kode_pos' => '90912'],
                                ]
                            ]
                        ]
                    ],
                    '73.15' => [
                        'nama' => 'Kabupaten Pinrang',
                        'kecamatan' => [
                            '73.15.01' => [
                                'nama' => 'Watang Sawitto',
                                'kelurahan' => [
                                    ['nama' => 'Sawitto', 'kode_pos' => '91211'],
                                    ['nama' => 'Macorawalie', 'kode_pos' => '91212'],
                                    ['nama' => 'Salo', 'kode_pos' => '91212'],
                                    ['nama' => 'Jaya', 'kode_pos' => '91212'],
                                    ['nama' => 'Benteng Sawitto', 'kode_pos' => '91211'],
                                    ['nama' => 'Pawamani', 'kode_pos' => '91212'],
                                ]
                            ],
                            '73.15.02' => [
                                'nama' => 'Paleteang',
                                'kelurahan' => [
                                    ['nama' => 'Temmassarangnge', 'kode_pos' => '91213'],
                                    ['nama' => 'Laleng Bata', 'kode_pos' => '91213'],
                                    ['nama' => 'Pacongang', 'kode_pos' => '91213'],
                                ]
                            ]
                        ]
                    ],
                    '73.14' => [
                        'nama' => 'Kabupaten Sidrap',
                        'kecamatan' => [
                            '73.14.01' => [
                                'nama' => 'Maritengngae',
                                'kelurahan' => [
                                    ['nama' => 'Pangkajene', 'kode_pos' => '91611'],
                                    ['nama' => 'Majjelling', 'kode_pos' => '91611'],
                                    ['nama' => 'Majjelling Watang', 'kode_pos' => '91611'],
                                    ['nama' => 'Lautang Benteng', 'kode_pos' => '91611'],
                                    ['nama' => 'Rijang Pulu', 'kode_pos' => '91611'],
                                    ['nama' => 'Allakuang', 'kode_pos' => '91611'],
                                ]
                            ],
                            '73.14.02' => [
                                'nama' => 'Baranti',
                                'kelurahan' => [
                                    ['nama' => 'Baranti', 'kode_pos' => '91651'],
                                    ['nama' => 'Benteng', 'kode_pos' => '91651'],
                                    ['nama' => 'Duampanua', 'kode_pos' => '91651'],
                                ]
                            ]
                        ]
                    ],
                    '73.07' => [
                        'nama' => 'Kabupaten Sinjai',
                        'kecamatan' => [
                            '73.07.01' => [
                                'nama' => 'Sinjai Utara',
                                'kelurahan' => [
                                    ['nama' => 'Balangnipa', 'kode_pos' => '92611'],
                                    ['nama' => 'Biringere', 'kode_pos' => '92615'],
                                    ['nama' => 'Lappa', 'kode_pos' => '92612'],
                                    ['nama' => 'Bongki', 'kode_pos' => '92611'],
                                    ['nama' => 'Gojeng', 'kode_pos' => '92611'],
                                    ['nama' => 'Lamatti Riau', 'kode_pos' => '92611'],
                                ]
                            ],
                            '73.07.02' => [
                                'nama' => 'Sinjai Selatan',
                                'kelurahan' => [
                                    ['nama' => 'Bikeru', 'kode_pos' => '92661'],
                                    ['nama' => 'Sangiasseri', 'kode_pos' => '92661'],
                                ]
                            ]
                        ]
                    ],
                    '73.18' => [
                        'nama' => 'Kabupaten Tana Toraja',
                        'kecamatan' => [
                            '73.18.01' => [
                                'nama' => 'Makale',
                                'kelurahan' => [
                                    ['nama' => 'Bombongan', 'kode_pos' => '91811'],
                                    ['nama' => 'Tondon Mamullu', 'kode_pos' => '91811'],
                                    ['nama' => 'Kamali Pentalluan', 'kode_pos' => '91811'],
                                    ['nama' => 'Ariang', 'kode_pos' => '91811'],
                                    ['nama' => 'Tarongko', 'kode_pos' => '91811'],
                                    ['nama' => 'Lapandan', 'kode_pos' => '91811'],
                                ]
                            ],
                            '73.18.02' => [
                                'nama' => 'Makale Utara',
                                'kelurahan' => [
                                    ['nama' => 'Lemo', 'kode_pos' => '91812'],
                                    ['nama' => 'Lion Tondok Iring', 'kode_pos' => '91812'],
                                ]
                            ]
                        ]
                    ],
                    '73.03' => [
                        'nama' => 'Kabupaten Bantaeng',
                        'kecamatan' => [
                            '73.03.01' => [
                                'nama' => 'Bantaeng',
                                'kelurahan' => [
                                    ['nama' => 'Pallantikang', 'kode_pos' => '92411'],
                                    ['nama' => 'Karatuang', 'kode_pos' => '92411'],
                                    ['nama' => 'Letta', 'kode_pos' => '92411'],
                                    ['nama' => 'Onto', 'kode_pos' => '92411'],
                                    ['nama' => 'Tappanjeng', 'kode_pos' => '92411'],
                                    ['nama' => 'Lembang', 'kode_pos' => '92411'],
                                ]
                            ],
                            '73.03.02' => [
                                'nama' => 'Bissappu',
                                'kelurahan' => [
                                    ['nama' => 'Bonto Jaya', 'kode_pos' => '92413'],
                                    ['nama' => 'Bonto Loe', 'kode_pos' => '92413'],
                                ]
                            ]
                        ]
                    ],
                    '73.04' => [
                        'nama' => 'Kabupaten Jeneponto',
                        'kecamatan' => [
                            '73.04.01' => [
                                'nama' => 'Binamu',
                                'kelurahan' => [
                                    ['nama' => 'Empoang', 'kode_pos' => '92311'],
                                    ['nama' => 'Empoang Utara', 'kode_pos' => '92311'],
                                    ['nama' => 'Panaikang', 'kode_pos' => '92311'],
                                    ['nama' => 'Pabiringa', 'kode_pos' => '92311'],
                                    ['nama' => 'Monro-Monro', 'kode_pos' => '92311'],
                                    ['nama' => 'Balang', 'kode_pos' => '92311'],
                                ]
                            ],
                            '73.04.02' => [
                                'nama' => 'Tamalatea',
                                'kelurahan' => [
                                    ['nama' => 'Bontotangnga', 'kode_pos' => '92351'],
                                    ['nama' => 'Tonrokassi', 'kode_pos' => '92351'],
                                ]
                            ]
                        ]
                    ],
                    '73.05' => [
                        'nama' => 'Kabupaten Takalar',
                        'kecamatan' => [
                            '73.05.01' => [
                                'nama' => 'Pattallassang',
                                'kelurahan' => [
                                    ['nama' => 'Pattallassang', 'kode_pos' => '92211'],
                                    ['nama' => 'Kalabbirang', 'kode_pos' => '92211'],
                                    ['nama' => 'Salaka', 'kode_pos' => '92211'],
                                    ['nama' => 'Bajeng', 'kode_pos' => '92211'],
                                    ['nama' => 'Sabintang', 'kode_pos' => '92211'],
                                ]
                            ],
                            '73.05.02' => [
                                'nama' => 'Polongbangkeng Utara',
                                'kelurahan' => [
                                    ['nama' => 'Palleko', 'kode_pos' => '92221'],
                                    ['nama' => 'Lassang', 'kode_pos' => '92221'],
                                ]
                            ]
                        ]
                    ],
                    '73.11' => [
                        'nama' => 'Kabupaten Barru',
                        'kecamatan' => [
                            '73.11.01' => [
                                'nama' => 'Barru',
                                'kelurahan' => [
                                    ['nama' => 'Sumpang Minangae', 'kode_pos' => '90711'],
                                    ['nama' => 'Coppo', 'kode_pos' => '90711'],
                                    ['nama' => 'Mangempang', 'kode_pos' => '90711'],
                                    ['nama' => 'Tuwung', 'kode_pos' => '90711'],
                                ]
                            ],
                            '73.11.02' => [
                                'nama' => 'Tanete Rilau',
                                'kelurahan' => [
                                    ['nama' => 'Lalolang', 'kode_pos' => '90713'],
                                    ['nama' => 'Tanete', 'kode_pos' => '90713'],
                                ]
                            ]
                        ]
                    ],
                    '73.10' => [
                        'nama' => 'Kabupaten Pangkep',
                        'kecamatan' => [
                            '73.10.01' => [
                                'nama' => 'Pangkajene',
                                'kelurahan' => [
                                    ['nama' => 'Padoang Doangan', 'kode_pos' => '90911'],
                                    ['nama' => 'Jagong', 'kode_pos' => '90911'],
                                    ['nama' => 'Sibatua', 'kode_pos' => '90911'],
                                    ['nama' => 'Pabundukang', 'kode_pos' => '90911'],
                                    ['nama' => 'Tekolabbua', 'kode_pos' => '90911'],
                                ]
                            ],
                            '73.10.02' => [
                                'nama' => 'Minasatene',
                                'kelurahan' => [
                                    ['nama' => 'Minasatene', 'kode_pos' => '90915'],
                                    ['nama' => 'Biraeng', 'kode_pos' => '90915'],
                                ]
                            ]
                        ]
                    ],
                    '73.12' => [
                        'nama' => 'Kabupaten Soppeng',
                        'kecamatan' => [
                            '73.12.01' => [
                                'nama' => 'Lalabata',
                                'kelurahan' => [
                                    ['nama' => 'Botto', 'kode_pos' => '90811'],
                                    ['nama' => 'Lapajung', 'kode_pos' => '90811'],
                                    ['nama' => 'Lalabata Rilau', 'kode_pos' => '90812'],
                                    ['nama' => 'Lemba', 'kode_pos' => '90811'],
                                    ['nama' => 'Salokaraja', 'kode_pos' => '90811'],
                                ]
                            ],
                            '73.12.02' => [
                                'nama' => 'Marioriwawo',
                                'kelurahan' => [
                                    ['nama' => 'Tettikenrarae', 'kode_pos' => '90852'],
                                    ['nama' => 'Congko', 'kode_pos' => '90852'],
                                ]
                            ]
                        ]
                    ],
                    '73.16' => [
                        'nama' => 'Kabupaten Enrekang',
                        'kecamatan' => [
                            '73.16.01' => [
                                'nama' => 'Enrekang',
                                'kelurahan' => [
                                    ['nama' => 'Juppandang', 'kode_pos' => '91711'],
                                    ['nama' => 'Galonta', 'kode_pos' => '91711'],
                                    ['nama' => 'Leuran', 'kode_pos' => '91711'],
                                    ['nama' => 'Pusserren', 'kode_pos' => '91711'],
                                ]
                            ],
                            '73.16.02' => [
                                'nama' => 'Maiwa',
                                'kelurahan' => [
                                    ['nama' => 'Bangkala', 'kode_pos' => '91751'],
                                    ['nama' => 'Maroangin', 'kode_pos' => '91751'],
                                ]
                            ]
                        ]
                    ],
                    '73.22' => [
                        'nama' => 'Kabupaten Luwu Utara',
                        'kecamatan' => [
                            '73.22.01' => [
                                'nama' => 'Masamba',
                                'kelurahan' => [
                                    ['nama' => 'Masamba', 'kode_pos' => '92961'],
                                    ['nama' => 'Baliase', 'kode_pos' => '92961'],
                                    ['nama' => 'Kappuna', 'kode_pos' => '92961'],
                                    ['nama' => 'Bone', 'kode_pos' => '92961'],
                                ]
                            ],
                            '73.22.02' => [
                                'nama' => 'Sabbang',
                                'kelurahan' => [
                                    ['nama' => 'Sabbang', 'kode_pos' => '92962'],
                                    ['nama' => 'Salama', 'kode_pos' => '92962'],
                                ]
                            ]
                        ]
                    ],
                    '73.25' => [
                        'nama' => 'Kabupaten Luwu Timur',
                        'kecamatan' => [
                            '73.25.01' => [
                                'nama' => 'Malili',
                                'kelurahan' => [
                                    ['nama' => 'Malili', 'kode_pos' => '92981'],
                                    ['nama' => 'Balantang', 'kode_pos' => '92981'],
                                    ['nama' => 'Wewangriu', 'kode_pos' => '92981'],
                                    ['nama' => 'Ussu', 'kode_pos' => '92981'],
                                ]
                            ],
                            '73.25.02' => [
                                'nama' => 'Nuha',
                                'kelurahan' => [
                                    ['nama' => 'Sorowako', 'kode_pos' => '92984'],
                                    ['nama' => 'Magani', 'kode_pos' => '92984'],
                                    ['nama' => 'Nikkel', 'kode_pos' => '92984'],
                                ]
                            ]
                        ]
                    ],
                    '73.01' => [
                        'nama' => 'Kepulauan Selayar',
                        'kecamatan' => [
                            '73.01.01' => [
                                'nama' => 'Benteng',
                                'kelurahan' => [
                                    ['nama' => 'Benteng', 'kode_pos' => '92811'],
                                    ['nama' => 'Benteng Utara', 'kode_pos' => '92811'],
                                    ['nama' => 'Benteng Selatan', 'kode_pos' => '92812'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '74' => [
                'nama' => 'Sulawesi Tenggara',
                'kabupaten' => [
                    '74.71' => [
                        'nama' => 'Kota Kendari',
                        'kecamatan' => [
                            '74.71.01' => [
                                'nama' => 'Mandonga',
                                'kelurahan' => [
                                    ['nama' => 'Mandonga', 'kode_pos' => '93111'],
                                    ['nama' => 'Korumba', 'kode_pos' => '93111'],
                                    ['nama' => 'Labibia', 'kode_pos' => '93111'],
                                    ['nama' => 'Wawombalata', 'kode_pos' => '93112'],
                                    ['nama' => 'Alolama', 'kode_pos' => '93111'],
                                ]
                            ],
                            '74.71.02' => [
                                'nama' => 'Kadia',
                                'kelurahan' => [
                                    ['nama' => 'Kadia', 'kode_pos' => '93117'],
                                    ['nama' => 'Bende', 'kode_pos' => '93117'],
                                    ['nama' => 'Pondambea', 'kode_pos' => '93117'],
                                    ['nama' => 'Anaiwoi', 'kode_pos' => '93117'],
                                    ['nama' => 'Wowawanggu', 'kode_pos' => '93117'],
                                ]
                            ],
                            '74.71.03' => [
                                'nama' => 'Baruga',
                                'kelurahan' => [
                                    ['nama' => 'Baruga', 'kode_pos' => '93116'],
                                    ['nama' => 'Lepo-Lepo', 'kode_pos' => '93116'],
                                    ['nama' => 'Wundudopi', 'kode_pos' => '93116'],
                                    ['nama' => 'Watubangga', 'kode_pos' => '93116'],
                                ]
                            ]
                        ]
                    ],
                    '74.72' => [
                        'nama' => 'Kota Baubau',
                        'kecamatan' => [
                            '74.72.01' => [
                                'nama' => 'Wolio',
                                'kelurahan' => [
                                    ['nama' => 'Bataraguru', 'kode_pos' => '93711'],
                                    ['nama' => 'Tomba', 'kode_pos' => '93711'],
                                    ['nama' => 'Wale', 'kode_pos' => '93711'],
                                    ['nama' => 'Wameo', 'kode_pos' => '93711'],
                                ]
                            ],
                            '74.72.02' => [
                                'nama' => 'Betoambari',
                                'kelurahan' => [
                                    ['nama' => 'Katobengke', 'kode_pos' => '93721'],
                                    ['nama' => 'Lipu', 'kode_pos' => '93721'],
                                    ['nama' => 'Sulaa', 'kode_pos' => '93721'],
                                ]
                            ]
                        ]
                    ],
                    '74.01' => [
                        'nama' => 'Kabupaten Kolaka',
                        'kecamatan' => [
                            '74.01.01' => [
                                'nama' => 'Kolaka',
                                'kelurahan' => [
                                    ['nama' => 'Lamokato', 'kode_pos' => '93511'],
                                    ['nama' => 'Lalombaa', 'kode_pos' => '93511'],
                                    ['nama' => 'Balandete', 'kode_pos' => '93512'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '75' => [
                'nama' => 'Gorontalo',
                'kabupaten' => [
                    '75.71' => [
                        'nama' => 'Kota Gorontalo',
                        'kecamatan' => [
                            '75.71.01' => [
                                'nama' => 'Kota Selatan',
                                'kelurahan' => [
                                    ['nama' => 'Limba U1', 'kode_pos' => '96115'],
                                    ['nama' => 'Biawao', 'kode_pos' => '96111'],
                                    ['nama' => 'Limba B', 'kode_pos' => '96115'],
                                    ['nama' => 'Limba U2', 'kode_pos' => '96115'],
                                    ['nama' => 'Pohe', 'kode_pos' => '96116'],
                                    ['nama' => 'Donggala', 'kode_pos' => '96116'],
                                ]
                            ],
                            '75.71.02' => [
                                'nama' => 'Kota Utara',
                                'kelurahan' => [
                                    ['nama' => 'Dembe Jaya', 'kode_pos' => '96121'],
                                    ['nama' => 'Wongkaditi', 'kode_pos' => '96122'],
                                    ['nama' => 'Wongkaditi Barat', 'kode_pos' => '96122'],
                                    ['nama' => 'Dulomo Utara', 'kode_pos' => '96123'],
                                    ['nama' => 'Dulomo Selatan', 'kode_pos' => '96123'],
                                ]
                            ],
                            '75.71.03' => [
                                'nama' => 'Kota Timur',
                                'kelurahan' => [
                                    ['nama' => 'Ipilo', 'kode_pos' => '96111'],
                                    ['nama' => 'Padebuolo', 'kode_pos' => '96112'],
                                    ['nama' => 'Bugis', 'kode_pos' => '96112'],
                                    ['nama' => 'Heledulaa Utara', 'kode_pos' => '96114'],
                                    ['nama' => 'Heledulaa Selatan', 'kode_pos' => '96114'],
                                ]
                            ]
                        ]
                    ],
                    '75.01' => [
                        'nama' => 'Kabupaten Gorontalo',
                        'kecamatan' => [
                            '75.01.01' => [
                                'nama' => 'Limboto',
                                'kelurahan' => [
                                    ['nama' => 'Limboto', 'kode_pos' => '96211'],
                                    ['nama' => 'Kayubulan', 'kode_pos' => '96211'],
                                    ['nama' => 'Hunggaluwa', 'kode_pos' => '96212'],
                                    ['nama' => 'Dutulanaa', 'kode_pos' => '96213'],
                                ]
                            ],
                            '75.01.02' => [
                                'nama' => 'Limboto Barat',
                                'kelurahan' => [
                                    ['nama' => 'Yosonegoro', 'kode_pos' => '96215'],
                                    ['nama' => 'Ombulo', 'kode_pos' => '96216'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '76' => [
                'nama' => 'Sulawesi Barat',
                'kabupaten' => [
                    '76.02' => [
                        'nama' => 'Kabupaten Mamuju',
                        'kecamatan' => [
                            '76.02.01' => [
                                'nama' => 'Mamuju',
                                'kelurahan' => [
                                    ['nama' => 'Binanga', 'kode_pos' => '91511'],
                                    ['nama' => 'Rimuku', 'kode_pos' => '91511'],
                                    ['nama' => 'Karema', 'kode_pos' => '91511'],
                                    ['nama' => 'Mamunyu', 'kode_pos' => '91511'],
                                    ['nama' => 'Batu Pannu', 'kode_pos' => '91511'],
                                ]
                            ],
                            '76.02.02' => [
                                'nama' => 'Simboro',
                                'kelurahan' => [
                                    ['nama' => 'Simboro', 'kode_pos' => '91512'],
                                    ['nama' => 'Rangas', 'kode_pos' => '91512'],
                                    ['nama' => 'Sumare', 'kode_pos' => '91512'],
                                    ['nama' => 'Tapandullu', 'kode_pos' => '91512'],
                                ]
                            ]
                        ]
                    ],
                    '76.04' => [
                        'nama' => 'Kabupaten Polewali Mandar',
                        'kecamatan' => [
                            '76.04.01' => [
                                'nama' => 'Polewali',
                                'kelurahan' => [
                                    ['nama' => 'Polewali', 'kode_pos' => '91515'],
                                    ['nama' => 'Pekkabata', 'kode_pos' => '91515'],
                                    ['nama' => 'Wattang', 'kode_pos' => '91515'],
                                    ['nama' => 'Madatte', 'kode_pos' => '91515'],
                                ]
                            ],
                            '76.04.02' => [
                                'nama' => 'Wonomulyo',
                                'kelurahan' => [
                                    ['nama' => 'Sidodadi', 'kode_pos' => '91552'],
                                    ['nama' => 'Banua Baru', 'kode_pos' => '91552'],
                                    ['nama' => 'Campurjo', 'kode_pos' => '91552'],
                                ]
                            ]
                        ]
                    ],
                    '76.01' => [
                        'nama' => 'Kabupaten Majene',
                        'kecamatan' => [
                            '76.01.01' => [
                                'nama' => 'Banggae',
                                'kelurahan' => [
                                    ['nama' => 'Banggae', 'kode_pos' => '91411'],
                                    ['nama' => 'Totoli', 'kode_pos' => '91412'],
                                    ['nama' => 'Rangas', 'kode_pos' => '91415'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '81' => [
                'nama' => 'Maluku',
                'kabupaten' => [
                    '81.71' => [
                        'nama' => 'Kota Ambon',
                        'kecamatan' => [
                            '81.71.01' => [
                                'nama' => 'Sirimau',
                                'kelurahan' => [
                                    ['nama' => 'Amantelo', 'kode_pos' => '97121'],
                                    ['nama' => 'Batu Merah', 'kode_pos' => '97128'],
                                ]
                            ],
                            '81.71.02' => [
                                'nama' => 'Nusaniwe',
                                'kelurahan' => [
                                    ['nama' => 'Benteng', 'kode_pos' => '97117'],
                                    ['nama' => 'Nusaniwe', 'kode_pos' => '97118'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '82' => [
                'nama' => 'Maluku Utara',
                'kabupaten' => [
                    '82.71' => [
                        'nama' => 'Kota Ternate',
                        'kecamatan' => [
                            '82.71.01' => [
                                'nama' => 'Ternate Tengah',
                                'kelurahan' => [
                                    ['nama' => 'Gamalama', 'kode_pos' => '97711'],
                                    ['nama' => 'Kelapa Pendek', 'kode_pos' => '97712'],
                                ]
                            ],
                            '82.71.02' => [
                                'nama' => 'Ternate Selatan',
                                'kelurahan' => [
                                    ['nama' => 'Bastiong', 'kode_pos' => '97716'],
                                    ['nama' => 'Kalumata', 'kode_pos' => '97717'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '91' => [
                'nama' => 'Papua Barat',
                'kabupaten' => [
                    '91.71' => [
                        'nama' => 'Kota Sorong',
                        'kecamatan' => [
                            '91.71.01' => [
                                'nama' => 'Sorong Kota',
                                'kelurahan' => [
                                    ['nama' => 'Kampung Baru', 'kode_pos' => '98411'],
                                    ['nama' => 'Klademak', 'kode_pos' => '98414'],
                                ]
                            ],
                            '91.71.02' => [
                                'nama' => 'Sorong Barat',
                                'kelurahan' => [
                                    ['nama' => 'Rufei', 'kode_pos' => '98411'],
                                    ['nama' => 'Tanjung Kasuari', 'kode_pos' => '98411'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
            '92' => [
                'nama' => 'Papua',
                'kabupaten' => [
                    '92.71' => [
                        'nama' => 'Kota Jayapura',
                        'kecamatan' => [
                            '92.71.01' => [
                                'nama' => 'Jayapura Utara',
                                'kelurahan' => [
                                    ['nama' => 'Gurabesi', 'kode_pos' => '99111'],
                                    ['nama' => 'Imbi', 'kode_pos' => '99111'],
                                ]
                            ],
                            '92.71.02' => [
                                'nama' => 'Abepura',
                                'kelurahan' => [
                                    ['nama' => 'Kota Baru', 'kode_pos' => '99351'],
                                    ['nama' => 'Vim', 'kode_pos' => '99351'],
                                ]
                            ]
                        ]
                    ]
                ]
            ],
        ];

        // Seed data hierarchically
        foreach ($dataWilayah as $provKode => $provData) {
            $provinsiId = DB::table('provinsi')->insertGetId([
                'kode'       => $provKode,
                'nama'       => $provData['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($provData['kabupaten'] as $kabKode => $kabData) {
                $kabupatenId = DB::table('kabupaten')->insertGetId([
                    'kode'        => $kabKode,
                    'provinsi_id' => $provinsiId,
                    'nama'        => $kabData['nama'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                foreach ($kabData['kecamatan'] as $kecKode => $kecData) {
                    $kecamatanId = DB::table('kecamatan')->insertGetId([
                        'kode'         => $kecKode,
                        'kabupaten_id' => $kabupatenId,
                        'nama'         => $kecData['nama'],
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);

                    foreach ($kecData['kelurahan'] as $idx => $kelData) {
                        $kelKode = $kecKode . '.' . str_pad($idx + 1, 3, '0', STR_PAD_LEFT);
                        DB::table('kelurahan')->insert([
                            'kode'         => $kelKode,
                            'kecamatan_id' => $kecamatanId,
                            'nama'         => $kelData['nama'],
                            'kode_pos'     => $kelData['kode_pos'],
                            'created_at'   => now(),
                            'updated_at'   => now(),
                        ]);
                    }
                }
            }
        }
    }
}
