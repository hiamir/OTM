<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('permissions')->delete();

        \DB::table('permissions')->insert(array (
            0 =>
            array (
                'id' => '01hqqba98nv5vdqwzykejh8k33',
                'model_name' => 'Admin',
                'name' => 'view Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 =>
            array (
                'id' => '01hqqba98qpz5qw4tmq1atarpn',
                'model_name' => 'Admin',
                'name' => 'create Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 =>
            array (
                'id' => '01hqqba98sc8776t9q9f7p0hjj',
                'model_name' => 'Admin',
                'name' => 'update Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 =>
            array (
                'id' => '01hqqba98tm35xrn973xy304d8',
                'model_name' => 'Admin',
                'name' => 'delete Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            4 =>
            array (
                'id' => '01hqqba98wpd0e7a4jq66w219w',
                'model_name' => 'Admin',
                'name' => 'restore Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            5 =>
            array (
                'id' => '01hqqba98xaexy2krg5vqapk0m',
                'model_name' => 'Admin',
                'name' => 'force-delete Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            6 =>
            array (
                'id' => '01hqqba98ypv5qc0cpm9agnw6v',
                'model_name' => 'Admin',
                'name' => 'replicate Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            7 =>
            array (
                'id' => '01hqqba98z6djbdcg0w0fswdpz',
                'model_name' => 'Admin',
                'name' => 'reorder Admin',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            8 =>
            array (
                'id' => '01hqqba9928waw62nfexh2r08c',
                'model_name' => 'City',
                'name' => 'view City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            9 =>
            array (
                'id' => '01hqqba993n89p448yf81v2m5a',
                'model_name' => 'City',
                'name' => 'create City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            10 =>
            array (
                'id' => '01hqqba994vmjap590t2v5mcj6',
                'model_name' => 'City',
                'name' => 'update City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            11 =>
            array (
                'id' => '01hqqba996bx3csq8jrekja1p9',
                'model_name' => 'City',
                'name' => 'delete City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            12 =>
            array (
                'id' => '01hqqba997tmw1xvqcb1ezw541',
                'model_name' => 'City',
                'name' => 'restore City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            13 =>
            array (
                'id' => '01hqqba9987cc2gk9qa2ezyeva',
                'model_name' => 'City',
                'name' => 'force-delete City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            14 =>
            array (
                'id' => '01hqqba99983kdb45ft6khpdkr',
                'model_name' => 'City',
                'name' => 'replicate City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            15 =>
            array (
                'id' => '01hqqba99a903wqvs8h7mwyg78',
                'model_name' => 'City',
                'name' => 'reorder City',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            16 =>
            array (
                'id' => '01hqqba99d8b5ragxryp0mg5z9',
                'model_name' => 'Country',
                'name' => 'view Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            17 =>
            array (
                'id' => '01hqqba99eda2yat3d9f8syjew',
                'model_name' => 'Country',
                'name' => 'create Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            18 =>
            array (
                'id' => '01hqqba99fh5phj4af5m9kkdkh',
                'model_name' => 'Country',
                'name' => 'update Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            19 =>
            array (
                'id' => '01hqqba99gygzw45tt84vjd027',
                'model_name' => 'Country',
                'name' => 'delete Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            20 =>
            array (
                'id' => '01hqqba99h30zvcpjcp7kjsx0v',
                'model_name' => 'Country',
                'name' => 'restore Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            21 =>
            array (
                'id' => '01hqqba99jxgbrt0yqsdmyhdyk',
                'model_name' => 'Country',
                'name' => 'force-delete Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            22 =>
            array (
                'id' => '01hqqba99mk3krssmf1vh3egrp',
                'model_name' => 'Country',
                'name' => 'replicate Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            23 =>
            array (
                'id' => '01hqqba99nzgt3hmwax8ypdy2z',
                'model_name' => 'Country',
                'name' => 'reorder Country',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            24 =>
            array (
                'id' => '01hqqba99r7njve3r7pmcyj0r2',
                'model_name' => 'Department',
                'name' => 'view Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            25 =>
            array (
                'id' => '01hqqba99s6yqjpapzefe86yw3',
                'model_name' => 'Department',
                'name' => 'create Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            26 =>
            array (
                'id' => '01hqqba99ty6dmn0bg1sk1ck07',
                'model_name' => 'Department',
                'name' => 'update Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            27 =>
            array (
                'id' => '01hqqba99ve6cphh5hwvjtwf52',
                'model_name' => 'Department',
                'name' => 'delete Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            28 =>
            array (
                'id' => '01hqqba99wvvn7q4eq2gw209by',
                'model_name' => 'Department',
                'name' => 'restore Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            29 =>
            array (
                'id' => '01hqqba99ys8kbdrfkv037a3f6',
                'model_name' => 'Department',
                'name' => 'force-delete Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            30 =>
            array (
                'id' => '01hqqba99zdmet018jvp8veydk',
                'model_name' => 'Department',
                'name' => 'replicate Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            31 =>
            array (
                'id' => '01hqqba9a0yk2xtcfr2jgh6ra1',
                'model_name' => 'Department',
                'name' => 'reorder Department',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            32 =>
            array (
                'id' => '01hqqba9a2nv9d59evv29xd7e5',
                'model_name' => 'DepartmentData',
                'name' => 'view DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            33 =>
            array (
                'id' => '01hqqba9a39byq22nca4kfjhex',
                'model_name' => 'DepartmentData',
                'name' => 'create DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            34 =>
            array (
                'id' => '01hqqba9a44fz1fq1asx545kvd',
                'model_name' => 'DepartmentData',
                'name' => 'update DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            35 =>
            array (
                'id' => '01hqqba9a6z2rnhe720pysps5v',
                'model_name' => 'DepartmentData',
                'name' => 'delete DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            36 =>
            array (
                'id' => '01hqqba9a8s9wd9yz67hynjptz',
                'model_name' => 'DepartmentData',
                'name' => 'restore DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            37 =>
            array (
                'id' => '01hqqba9aa05dmtfjwk1azg14s',
                'model_name' => 'DepartmentData',
                'name' => 'force-delete DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            38 =>
            array (
                'id' => '01hqqba9abphp9qreschmavf2m',
                'model_name' => 'DepartmentData',
                'name' => 'replicate DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            39 =>
            array (
                'id' => '01hqqba9ad9a9nanrvywf6wt17',
                'model_name' => 'DepartmentData',
                'name' => 'reorder DepartmentData',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            40 =>
            array (
                'id' => '01hqqba9ah1f99vf01faxp418x',
                'model_name' => 'DepartmentType',
                'name' => 'view DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            41 =>
            array (
                'id' => '01hqqba9akt0a96de8w64gw1ap',
                'model_name' => 'DepartmentType',
                'name' => 'create DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            42 =>
            array (
                'id' => '01hqqba9amkx5j2hwqmdg7gab5',
                'model_name' => 'DepartmentType',
                'name' => 'update DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            43 =>
            array (
                'id' => '01hqqba9apjdbbhky5eyc3hxnh',
                'model_name' => 'DepartmentType',
                'name' => 'delete DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            44 =>
            array (
                'id' => '01hqqba9aqxwjvvv7hcmf2p2h8',
                'model_name' => 'DepartmentType',
                'name' => 'restore DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            45 =>
            array (
                'id' => '01hqqba9asv2t7z2vxqwrpcqst',
                'model_name' => 'DepartmentType',
                'name' => 'force-delete DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            46 =>
            array (
                'id' => '01hqqba9at8v90hhxwatc8cyye',
                'model_name' => 'DepartmentType',
                'name' => 'replicate DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            47 =>
            array (
                'id' => '01hqqba9avy6rrerz7apk2008r',
                'model_name' => 'DepartmentType',
                'name' => 'reorder DepartmentType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            48 =>
            array (
                'id' => '01hqqba9axmtkrdyeedcwywtey',
                'model_name' => 'Honorific',
                'name' => 'view Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            49 =>
            array (
                'id' => '01hqqba9azwh8tte69xz5ze3n4',
                'model_name' => 'Honorific',
                'name' => 'create Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            50 =>
            array (
                'id' => '01hqqba9b0p5wdj262n04be1fb',
                'model_name' => 'Honorific',
                'name' => 'update Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            51 =>
            array (
                'id' => '01hqqba9b1sbfct5qmqd8e2ctn',
                'model_name' => 'Honorific',
                'name' => 'delete Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            52 =>
            array (
                'id' => '01hqqba9b2c74pp6vz5gh5ms9g',
                'model_name' => 'Honorific',
                'name' => 'restore Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            53 =>
            array (
                'id' => '01hqqba9b3ne8v6dv98n5bx899',
                'model_name' => 'Honorific',
                'name' => 'force-delete Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            54 =>
            array (
                'id' => '01hqqba9b4vkdqwyhwkf609bz6',
                'model_name' => 'Honorific',
                'name' => 'replicate Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            55 =>
            array (
                'id' => '01hqqba9b6c1pwfyq2dd2d8vhs',
                'model_name' => 'Honorific',
                'name' => 'reorder Honorific',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            56 =>
            array (
                'id' => '01hqqba9b9ngdvrrn0tpzy3n4m',
                'model_name' => 'HonorificType',
                'name' => 'view HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            57 =>
            array (
                'id' => '01hqqba9ba8b07z027c5amdb7d',
                'model_name' => 'HonorificType',
                'name' => 'create HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            58 =>
            array (
                'id' => '01hqqba9bb8w7ebbydsn4rr65a',
                'model_name' => 'HonorificType',
                'name' => 'update HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            59 =>
            array (
                'id' => '01hqqba9bc1enz23myr53rwncr',
                'model_name' => 'HonorificType',
                'name' => 'delete HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            60 =>
            array (
                'id' => '01hqqba9be3k8y0njacc09vh53',
                'model_name' => 'HonorificType',
                'name' => 'restore HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            61 =>
            array (
                'id' => '01hqqba9bfe76ty59kd22fehcx',
                'model_name' => 'HonorificType',
                'name' => 'force-delete HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            62 =>
            array (
                'id' => '01hqqba9bgm4v3mtnnns3mfnj1',
                'model_name' => 'HonorificType',
                'name' => 'replicate HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            63 =>
            array (
                'id' => '01hqqba9bhkzqfr7yq9v2vqrfx',
                'model_name' => 'HonorificType',
                'name' => 'reorder HonorificType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            64 =>
            array (
                'id' => '01hqqba9bk3azh40r7qgm87et4',
                'model_name' => 'Invitation',
                'name' => 'view Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            65 =>
            array (
                'id' => '01hqqba9bnba5e5dchmxbkt4jc',
                'model_name' => 'Invitation',
                'name' => 'create Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            66 =>
            array (
                'id' => '01hqqba9bp8p5zm645pzy12csb',
                'model_name' => 'Invitation',
                'name' => 'update Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            67 =>
            array (
                'id' => '01hqqba9bq5prkce21ntej32de',
                'model_name' => 'Invitation',
                'name' => 'delete Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            68 =>
            array (
                'id' => '01hqqba9bstzeww5fjtk5qffbh',
                'model_name' => 'Invitation',
                'name' => 'restore Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            69 =>
            array (
                'id' => '01hqqba9btnb4m7w4hdabzeqvr',
                'model_name' => 'Invitation',
                'name' => 'force-delete Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            70 =>
            array (
                'id' => '01hqqba9bvpxdpqxmvds5n5msx',
                'model_name' => 'Invitation',
                'name' => 'replicate Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            71 =>
            array (
                'id' => '01hqqba9bx9dwnbmp2zf63yfj6',
                'model_name' => 'Invitation',
                'name' => 'reorder Invitation',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            72 =>
            array (
                'id' => '01hqqba9bzpse9n4jj3e86w86k',
                'model_name' => 'Organization',
                'name' => 'view Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            73 =>
            array (
                'id' => '01hqqba9c0c787pmt2f1tay3f6',
                'model_name' => 'Organization',
                'name' => 'create Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            74 =>
            array (
                'id' => '01hqqba9c1w147qs121bvhr1s0',
                'model_name' => 'Organization',
                'name' => 'update Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            75 =>
            array (
                'id' => '01hqqba9c2tb06g5d8svvnqy6e',
                'model_name' => 'Organization',
                'name' => 'delete Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            76 =>
            array (
                'id' => '01hqqba9c36f8strx320pnbc4w',
                'model_name' => 'Organization',
                'name' => 'restore Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            77 =>
            array (
                'id' => '01hqqba9c54jaymb4kfs4gr4fp',
                'model_name' => 'Organization',
                'name' => 'force-delete Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            78 =>
            array (
                'id' => '01hqqba9c63zhp2xmcst1c79s8',
                'model_name' => 'Organization',
                'name' => 'replicate Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            79 =>
            array (
                'id' => '01hqqba9c7yy7rft8nd6afb24b',
                'model_name' => 'Organization',
                'name' => 'reorder Organization',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            80 =>
            array (
                'id' => '01hqqba9cbvn6852v3recwt5q3',
                'model_name' => 'OrganizationType',
                'name' => 'view OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            81 =>
            array (
                'id' => '01hqqba9cca34dw27sct167j84',
                'model_name' => 'OrganizationType',
                'name' => 'create OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            82 =>
            array (
                'id' => '01hqqba9cd13z7dhag8hdxwva8',
                'model_name' => 'OrganizationType',
                'name' => 'update OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            83 =>
            array (
                'id' => '01hqqba9cecy5hv3akddkt1asz',
                'model_name' => 'OrganizationType',
                'name' => 'delete OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            84 =>
            array (
                'id' => '01hqqba9cg7f3h6v4ayasge15j',
                'model_name' => 'OrganizationType',
                'name' => 'restore OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            85 =>
            array (
                'id' => '01hqqba9chv0xgja0asgv75f8q',
                'model_name' => 'OrganizationType',
                'name' => 'force-delete OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            86 =>
            array (
                'id' => '01hqqba9cjq0mqh9jar5kfk3g5',
                'model_name' => 'OrganizationType',
                'name' => 'replicate OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            87 =>
            array (
                'id' => '01hqqba9ckrj8asvgrw8x8qk6s',
                'model_name' => 'OrganizationType',
                'name' => 'reorder OrganizationType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            88 =>
            array (
                'id' => '01hqqba9cpsqfqc438cd6nhh4n',
                'model_name' => 'Permission',
                'name' => 'view Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            89 =>
            array (
                'id' => '01hqqba9cqpg4pdmkb7vxr09qw',
                'model_name' => 'Permission',
                'name' => 'create Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            90 =>
            array (
                'id' => '01hqqba9crvbv5ve27xc6qnk08',
                'model_name' => 'Permission',
                'name' => 'update Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            91 =>
            array (
                'id' => '01hqqba9cs923q4yaxyq5wh1r8',
                'model_name' => 'Permission',
                'name' => 'delete Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            92 =>
            array (
                'id' => '01hqqba9cvnqr0rx1h3c3gz66t',
                'model_name' => 'Permission',
                'name' => 'restore Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            93 =>
            array (
                'id' => '01hqqba9cxdwmtfepy5f2h19an',
                'model_name' => 'Permission',
                'name' => 'force-delete Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            94 =>
            array (
                'id' => '01hqqba9cybbmvdms65x1dhmnc',
                'model_name' => 'Permission',
                'name' => 'replicate Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            95 =>
            array (
                'id' => '01hqqba9d08ac2yk946hkgcffv',
                'model_name' => 'Permission',
                'name' => 'reorder Permission',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            96 =>
            array (
                'id' => '01hqqba9d2zjymdcc2trjbc2ce',
                'model_name' => 'Role',
                'name' => 'view Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            97 =>
            array (
                'id' => '01hqqba9d4wk2px9y8602y3f3w',
                'model_name' => 'Role',
                'name' => 'create Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            98 =>
            array (
                'id' => '01hqqba9d59w7s2dsqs2dv3y5g',
                'model_name' => 'Role',
                'name' => 'update Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            99 =>
            array (
                'id' => '01hqqba9d6dt1n4fhsbjvyn03k',
                'model_name' => 'Role',
                'name' => 'delete Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            100 =>
            array (
                'id' => '01hqqba9d754yw404a7ybwdrh1',
                'model_name' => 'Role',
                'name' => 'restore Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            101 =>
            array (
                'id' => '01hqqba9d8ajmfbp6xe8cnjcy3',
                'model_name' => 'Role',
                'name' => 'force-delete Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            102 =>
            array (
                'id' => '01hqqba9d9apm9xy3vme95p203',
                'model_name' => 'Role',
                'name' => 'replicate Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            103 =>
            array (
                'id' => '01hqqba9damdf0z7bkmezf31hv',
                'model_name' => 'Role',
                'name' => 'reorder Role',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            104 =>
            array (
                'id' => '01hqqba9ddvk55j6ph700h18ga',
                'model_name' => 'State',
                'name' => 'view State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            105 =>
            array (
                'id' => '01hqqba9defwq9qa1eby49fqrx',
                'model_name' => 'State',
                'name' => 'create State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            106 =>
            array (
                'id' => '01hqqba9dfgzmxxc0788absmk2',
                'model_name' => 'State',
                'name' => 'update State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            107 =>
            array (
                'id' => '01hqqba9dg11kbkfy2c66tcenh',
                'model_name' => 'State',
                'name' => 'delete State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            108 =>
            array (
                'id' => '01hqqba9djw7576rn6994accyp',
                'model_name' => 'State',
                'name' => 'restore State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            109 =>
            array (
                'id' => '01hqqba9dksc3wr8atpp0fx0bd',
                'model_name' => 'State',
                'name' => 'force-delete State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            110 =>
            array (
                'id' => '01hqqba9dn399wrdcffeyza9dp',
                'model_name' => 'State',
                'name' => 'replicate State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            111 =>
            array (
                'id' => '01hqqba9dpk9h1g5cf1pxxp1tb',
                'model_name' => 'State',
                'name' => 'reorder State',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            112 =>
            array (
                'id' => '01hqqba9dsbxex912t68x0z2g7',
                'model_name' => 'StateType',
                'name' => 'view StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            113 =>
            array (
                'id' => '01hqqba9dtnswjyw9c276hzscq',
                'model_name' => 'StateType',
                'name' => 'create StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            114 =>
            array (
                'id' => '01hqqba9dwtpg573dy0cz0c2z9',
                'model_name' => 'StateType',
                'name' => 'update StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            115 =>
            array (
                'id' => '01hqqba9dxae719qjmv3mnmn8p',
                'model_name' => 'StateType',
                'name' => 'delete StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            116 =>
            array (
                'id' => '01hqqba9dzv2p8h867p7v0nbtp',
                'model_name' => 'StateType',
                'name' => 'restore StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            117 =>
            array (
                'id' => '01hqqba9e02c014qjvetj1118v',
                'model_name' => 'StateType',
                'name' => 'force-delete StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            118 =>
            array (
                'id' => '01hqqba9e1qh26xqm1f8f04mht',
                'model_name' => 'StateType',
                'name' => 'replicate StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            119 =>
            array (
                'id' => '01hqqba9e2qgxwdpyrxaaphv4g',
                'model_name' => 'StateType',
                'name' => 'reorder StateType',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            120 =>
            array (
                'id' => '01hqqba9e5zfw7d9kneh72th69',
                'model_name' => 'Team',
                'name' => 'view Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            121 =>
            array (
                'id' => '01hqqba9e6cyn7em0fvtyfq9ck',
                'model_name' => 'Team',
                'name' => 'create Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            122 =>
            array (
                'id' => '01hqqba9e79zek3grp16kvk05p',
                'model_name' => 'Team',
                'name' => 'update Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            123 =>
            array (
                'id' => '01hqqba9e9bz6tn6jw7r5dv46x',
                'model_name' => 'Team',
                'name' => 'delete Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            124 =>
            array (
                'id' => '01hqqba9ea0kfrxkt8hz4jn676',
                'model_name' => 'Team',
                'name' => 'restore Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            125 =>
            array (
                'id' => '01hqqba9ebrhwswk1k659kcp1v',
                'model_name' => 'Team',
                'name' => 'force-delete Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            126 =>
            array (
                'id' => '01hqqba9edfa83h9d1397e6vpb',
                'model_name' => 'Team',
                'name' => 'replicate Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            127 =>
            array (
                'id' => '01hqqba9eep5t8a1zs5p6sa9fk',
                'model_name' => 'Team',
                'name' => 'reorder Team',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            128 =>
            array (
                'id' => '01hqqba9ehdszdh8kfad9kcvhc',
                'model_name' => 'Tenant',
                'name' => 'view Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            129 =>
            array (
                'id' => '01hqqba9eja9qrks0rtyktz5ne',
                'model_name' => 'Tenant',
                'name' => 'create Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            130 =>
            array (
                'id' => '01hqqba9ekb3kf1tyj469ds6bv',
                'model_name' => 'Tenant',
                'name' => 'update Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            131 =>
            array (
                'id' => '01hqqba9en9brveqasrx3n8gds',
                'model_name' => 'Tenant',
                'name' => 'delete Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            132 =>
            array (
                'id' => '01hqqba9epvzd32jt2bnchc8tk',
                'model_name' => 'Tenant',
                'name' => 'restore Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            133 =>
            array (
                'id' => '01hqqba9eqg5mhemr5ynv9jxwa',
                'model_name' => 'Tenant',
                'name' => 'force-delete Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            134 =>
            array (
                'id' => '01hqqba9er07p9ndjegw7hq9r9',
                'model_name' => 'Tenant',
                'name' => 'replicate Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            135 =>
            array (
                'id' => '01hqqba9es87t5srb1zgn417zq',
                'model_name' => 'Tenant',
                'name' => 'reorder Tenant',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            136 =>
            array (
                'id' => '01hqqba9ev4dqdt64379mmr48d',
                'model_name' => 'User',
            'name' => 'view User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:39:16',
            ),
            137 =>
            array (
                'id' => '01hqqba9ewjkqypdhpn91rkmnr',
                'model_name' => 'User',
            'name' => 'create User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:39:32',
            ),
            138 =>
            array (
                'id' => '01hqqba9ey1c72bex8q658ebpe',
                'model_name' => 'User',
            'name' => 'update User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:39:40',
            ),
            139 =>
            array (
                'id' => '01hqqba9ezzpvm8tghphea55d9',
                'model_name' => 'User',
            'name' => 'delete User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:39:53',
            ),
            140 =>
            array (
                'id' => '01hqqba9f1k114xzwykhgwacgj',
                'model_name' => 'User',
            'name' => 'restore User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:40:04',
            ),
            141 =>
            array (
                'id' => '01hqqba9f20z5s3a1h7ffy1sr0',
                'model_name' => 'User',
            'name' => 'force-delete User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:40:15',
            ),
            142 =>
            array (
                'id' => '01hqqba9f3rkrhpk107yas1rbr',
                'model_name' => 'User',
            'name' => 'replicate User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:40:28',
            ),
            143 =>
            array (
                'id' => '01hqqba9f4etj0bdxjpzpc3608',
                'model_name' => 'User',
            'name' => 'reorder User (Admin)',
                'guard_name' => 'admin',
                'created_at' => NULL,
                'updated_at' => '2024-03-26 09:41:11',
            ),
            144 =>
            array (
                'id' => '01hswv4a8377ve85jkec0zx91p',
                'model_name' => 'Author',
                'name' => 'view Author',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 07:38:22',
                'updated_at' => '2024-03-26 07:38:22',
            ),
            145 =>
            array (
                'id' => '01hswv4mkz5xp63m9q8h7y9m1z',
                'model_name' => 'Author',
                'name' => 'create Author',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 07:38:33',
                'updated_at' => '2024-03-26 07:38:33',
            ),
            146 =>
            array (
                'id' => '01hswv4y8ydbva8g0p95h9jags',
                'model_name' => 'Author',
                'name' => 'update Author',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 07:38:43',
                'updated_at' => '2024-03-26 07:38:43',
            ),
            147 =>
            array (
                'id' => '01hswv5cnv7hkxv9rgmcmnwte2',
                'model_name' => 'Author',
                'name' => 'delete Author',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 07:38:58',
                'updated_at' => '2024-03-26 07:38:58',
            ),
            148 =>
            array (
                'id' => '01hswv5q5hmbknpyxec8a7mzrp',
                'model_name' => 'Author',
                'name' => 'restore Author',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 07:39:08',
                'updated_at' => '2024-03-26 07:39:08',
            ),
            149 =>
            array (
                'id' => '01hswv65trrmskbgv39kf81hxf',
                'model_name' => 'Author',
                'name' => 'force-delete Author',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 07:39:23',
                'updated_at' => '2024-03-26 07:39:23',
            ),
            150 =>
            array (
                'id' => '01hsx26wz4qqzp1zag04dgeckb',
                'model_name' => 'User',
                'name' => 'view User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:42:07',
                'updated_at' => '2024-03-26 09:42:07',
            ),
            151 =>
            array (
                'id' => '01hsx275hwrc9mbtpte2dm7wsd',
                'model_name' => 'User',
                'name' => 'create User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:42:16',
                'updated_at' => '2024-03-26 09:42:16',
            ),
            152 =>
            array (
                'id' => '01hsx27fbvffcsbkn588pzt4n1',
                'model_name' => 'User',
                'name' => 'update User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:42:26',
                'updated_at' => '2024-03-26 09:42:26',
            ),
            153 =>
            array (
                'id' => '01hsx27qzc56h0r3xahx8vg84j',
                'model_name' => 'User',
                'name' => 'delete User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:42:35',
                'updated_at' => '2024-03-26 09:42:35',
            ),
            154 =>
            array (
                'id' => '01hsx282k5aw8a7acp34wcbrwt',
                'model_name' => 'User',
                'name' => 'restore User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:42:46',
                'updated_at' => '2024-03-26 09:42:46',
            ),
            155 =>
            array (
                'id' => '01hsx28d84ta5axpgqs8wxcfqq',
                'model_name' => 'User',
                'name' => 'force-delete User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:42:57',
                'updated_at' => '2024-03-26 09:42:57',
            ),
            156 =>
            array (
                'id' => '01hsx299vy869hyech3g4txk3e',
                'model_name' => 'User',
                'name' => 'replicate User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:43:26',
                'updated_at' => '2024-03-26 09:43:26',
            ),
            157 =>
            array (
                'id' => '01hsx29r0frnb5dgac9x6rzyv9',
                'model_name' => 'User',
                'name' => 'reorder User',
                'guard_name' => 'web',
                'created_at' => '2024-03-26 09:43:40',
                'updated_at' => '2024-03-26 09:43:40',
            ),
            158 =>
            array (
                'id' => '01hszh013rf6av4dywwn2qj4vt',
                'model_name' => 'Manuscript',
                'name' => 'view Manuscript',
                'guard_name' => 'web',
                'created_at' => '2024-03-27 08:38:59',
                'updated_at' => '2024-03-27 08:38:59',
            ),
            159 =>
            array (
                'id' => '01hszh098dc9wqq3f91zjyw7tn',
                'model_name' => 'Manuscript',
                'name' => 'create Manuscript',
                'guard_name' => 'web',
                'created_at' => '2024-03-27 08:39:08',
                'updated_at' => '2024-03-27 08:39:08',
            ),
            160 =>
            array (
                'id' => '01hszh0kj2rypfy157gv5xv1ms',
                'model_name' => 'Manuscript',
                'name' => 'update Manuscript',
                'guard_name' => 'web',
                'created_at' => '2024-03-27 08:39:18',
                'updated_at' => '2024-03-27 08:39:18',
            ),
            161 =>
            array (
                'id' => '01hszh0yg4vfd75fxtf2zjdhjn',
                'model_name' => 'Manuscript',
                'name' => 'delete Manuscript',
                'guard_name' => 'web',
                'created_at' => '2024-03-27 08:39:30',
                'updated_at' => '2024-03-27 08:39:30',
            ),
            162 =>
            array (
                'id' => '01hszh16hdgd3qdnfbcfmvb7t5',
                'model_name' => 'Manuscript',
                'name' => 'restore Manuscript',
                'guard_name' => 'web',
                'created_at' => '2024-03-27 08:39:38',
                'updated_at' => '2024-03-27 08:39:38',
            ),
            163 =>
            array (
                'id' => '01hszh1gjqc45spr1915jw9zgy',
                'model_name' => 'Manuscript',
                'name' => 'force-delete Manuscript',
                'guard_name' => 'web',
                'created_at' => '2024-03-27 08:39:48',
                'updated_at' => '2024-03-27 08:39:48',
            ),
            164 =>
            array (
                'id' => '01hw280174hfmns7rmd3zj9hk0',
                'model_name' => 'journal',
                'name' => 'view Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-22 06:30:49',
                'updated_at' => '2024-04-22 06:30:49',
            ),
            165 =>
            array (
                'id' => '01hw280jv4sf7b3g2ccwvwd44e',
                'model_name' => 'journal',
                'name' => 'create Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-22 06:31:07',
                'updated_at' => '2024-04-22 06:31:07',
            ),
            166 =>
            array (
                'id' => '01hw28105v42qf5xp72zz499fn',
                'model_name' => 'journal',
                'name' => 'update Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-22 06:31:21',
                'updated_at' => '2024-04-22 06:31:21',
            ),
            167 =>
            array (
                'id' => '01hw281gnwe9w0c470v44ge27h',
                'model_name' => 'journal',
                'name' => 'delete Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-22 06:31:38',
                'updated_at' => '2024-04-22 06:31:38',
            ),
            168 =>
            array (
                'id' => '01hw28209rna672ry5ftgh5tgr',
                'model_name' => 'journal',
                'name' => 'force-delete Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-22 06:31:54',
                'updated_at' => '2024-04-22 06:31:54',
            ),
            169 =>
            array (
                'id' => '01hw282cc8xbf95qgvef4tbms3',
                'model_name' => 'journal',
                'name' => 'restore Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-22 06:32:06',
                'updated_at' => '2024-04-22 06:32:06',
            ),
            170 =>
            array (
                'id' => '01hw2830w4yf00qxzv328awp1m',
                'model_name' => 'journal',
                'name' => 'replicate Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-22 06:32:27',
                'updated_at' => '2024-04-22 06:32:27',
            ),
            171 =>
            array (
                'id' => '01hw7xqk1t8y0yrqc180vvp8z6',
                'model_name' => 'Task',
                'name' => 'view Task',
                'guard_name' => 'web',
                'created_at' => '2024-04-24 11:26:54',
                'updated_at' => '2024-04-24 11:30:45',
            ),
            172 =>
            array (
                'id' => '01hw7xqy95k3rj9sfft05zejkw',
                'model_name' => 'Task',
                'name' => 'create Task',
                'guard_name' => 'web',
                'created_at' => '2024-04-24 11:27:05',
                'updated_at' => '2024-04-24 11:30:52',
            ),
            173 =>
            array (
                'id' => '01hw7xredkz5zypqve1x4q0zdw',
                'model_name' => 'Task',
                'name' => 'update Task',
                'guard_name' => 'web',
                'created_at' => '2024-04-24 11:27:22',
                'updated_at' => '2024-04-24 11:30:59',
            ),
            174 =>
            array (
                'id' => '01hw7xs4c6c7p0fffq6sp38ee2',
                'model_name' => 'Task',
                'name' => 'delete Task',
                'guard_name' => 'web',
                'created_at' => '2024-04-24 11:27:44',
                'updated_at' => '2024-04-24 11:31:06',
            ),
            175 =>
            array (
                'id' => '01hw7xst00650yg6f9vncv80f6',
                'model_name' => 'Task',
                'name' => 'force-delete Task',
                'guard_name' => 'web',
                'created_at' => '2024-04-24 11:28:06',
                'updated_at' => '2024-04-24 11:31:11',
            ),
            176 =>
            array (
                'id' => '01hw7xt6hs9zet1mjkdpr4dcv5',
                'model_name' => 'Task',
                'name' => 'restore Task',
                'guard_name' => 'web',
                'created_at' => '2024-04-24 11:28:19',
                'updated_at' => '2024-04-24 11:31:17',
            ),
            177 =>
            array (
                'id' => '01hwa6tv2hb8bcv631xzr2pkh0',
                'model_name' => 'ManuscriptProgressTypeCategory',
                'name' => 'view ManuscriptProgressTypeCategory',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:44:26',
                'updated_at' => '2024-04-25 08:44:26',
            ),
            178 =>
            array (
                'id' => '01hwa6v28p20t8tqzdhvdmkcp1',
                'model_name' => 'ManuscriptProgressTypeCategory',
                'name' => 'create ManuscriptProgressTypeCategory',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:44:33',
                'updated_at' => '2024-04-25 08:44:33',
            ),
            179 =>
            array (
                'id' => '01hwa6v9j49b0n30fvjrqsb5vd',
                'model_name' => 'ManuscriptProgressTypeCategory',
                'name' => 'update ManuscriptProgressTypeCategory',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:44:41',
                'updated_at' => '2024-04-25 08:44:41',
            ),
            180 =>
            array (
                'id' => '01hwa6veyv6vsbc081f2v5kpfk',
                'model_name' => 'ManuscriptProgressTypeCategory',
                'name' => 'delete ManuscriptProgressTypeCategory',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:44:46',
                'updated_at' => '2024-04-25 08:44:46',
            ),
            181 =>
            array (
                'id' => '01hwa6vrt67wkctmcndvkj2x1q',
                'model_name' => 'ManuscriptProgressTypeCategory',
                'name' => 'force-delete ManuscriptProgressTypeCategory',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:44:57',
                'updated_at' => '2024-04-25 08:44:57',
            ),
            182 =>
            array (
                'id' => '01hwa6w05faf361xqayy6c68bc',
                'model_name' => 'ManuscriptProgressTypeCategory',
                'name' => 'restore ManuscriptProgressTypeCategory',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:45:04',
                'updated_at' => '2024-04-25 08:45:04',
            ),
            183 =>
            array (
                'id' => '01hwa764xnk8a0yp5j43xzvndj',
                'model_name' => 'ManuscriptProgressType',
                'name' => 'view ManuscriptProgressType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:50:37',
                'updated_at' => '2024-04-25 08:50:37',
            ),
            184 =>
            array (
                'id' => '01hwa76b8jfdhcaw7bnsnpb6ct',
                'model_name' => 'ManuscriptProgressType',
                'name' => 'create ManuscriptProgressType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:50:43',
                'updated_at' => '2024-04-25 08:50:43',
            ),
            185 =>
            array (
                'id' => '01hwa76j0vk34mgmczmdakk8s0',
                'model_name' => 'ManuscriptProgressType',
                'name' => 'update ManuscriptProgressType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:50:50',
                'updated_at' => '2024-04-25 08:50:50',
            ),
            186 =>
            array (
                'id' => '01hwa76r2pxev20rjkx5yby7s6',
                'model_name' => 'ManuscriptProgressType',
                'name' => 'delete ManuscriptProgressType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:50:56',
                'updated_at' => '2024-04-25 08:50:56',
            ),
            187 =>
            array (
                'id' => '01hwa77190fym2398pwnnddjmj',
                'model_name' => 'ManuscriptProgressType',
                'name' => 'force-delete ManuscriptProgressType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:51:06',
                'updated_at' => '2024-04-25 08:51:06',
            ),
            188 =>
            array (
                'id' => '01hwa77f3hksbx2ayhe3pd5wp1',
                'model_name' => 'ManuscriptProgressType',
                'name' => 'restore ManuscriptProgressType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 08:51:20',
                'updated_at' => '2024-04-25 08:51:20',
            ),
            189 =>
            array (
                'id' => '01hwagkbc7vehwtveaa9g85qk7',
                'model_name' => 'Admin',
                'name' => 'can-access Admin',
                'guard_name' => 'admin',
                'created_at' => '2024-04-25 11:35:06',
                'updated_at' => '2024-04-25 11:35:06',
            ),
            190 =>
            array (
                'id' => '01hwagkwbn1vjpk931qhg6ayxg',
                'model_name' => 'User',
                'name' => 'can-access User',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:35:24',
                'updated_at' => '2024-04-25 11:35:24',
            ),
            191 =>
            array (
                'id' => '01hwagm8bjr1zvgp22spdw7f3x',
                'model_name' => 'City',
                'name' => 'can-access City',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:35:36',
                'updated_at' => '2024-04-25 11:35:36',
            ),
            192 =>
            array (
                'id' => '01hwagmm9d7z4jwzvjqb8t4aej',
                'model_name' => 'Country',
                'name' => 'can-access Country',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:35:48',
                'updated_at' => '2024-04-25 11:35:48',
            ),
            193 =>
            array (
                'id' => '01hwagmxkrq77cqattswcq9jkw',
                'model_name' => 'State',
                'name' => 'can-access State',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:35:58',
                'updated_at' => '2024-04-25 11:35:58',
            ),
            194 =>
            array (
                'id' => '01hwagn9002xc1bhk4s3hrxjr9',
                'model_name' => 'Department',
                'name' => 'can-access Department',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:36:09',
                'updated_at' => '2024-04-25 11:36:09',
            ),
            195 =>
            array (
                'id' => '01hwagnzc0z4v4ywwx8tpd21jz',
                'model_name' => 'DepartmentData',
                'name' => 'can-access DepartmentData',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:36:32',
                'updated_at' => '2024-04-25 11:36:32',
            ),
            196 =>
            array (
                'id' => '01hwagpesnz27mp38daq4xdcnj',
                'model_name' => 'Honorific',
                'name' => 'can-access Honorific',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:36:48',
                'updated_at' => '2024-04-25 11:36:48',
            ),
            197 =>
            array (
                'id' => '01hwagq0f78ehbtg0q3nanjw35',
                'model_name' => 'HonorificType',
                'name' => 'can-access HonorificType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:37:06',
                'updated_at' => '2024-04-25 11:37:06',
            ),
            198 =>
            array (
                'id' => '01hwagqdjp66c8k90k44pa57ea',
                'model_name' => 'Invitation',
                'name' => 'can-access Invitation',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:37:20',
                'updated_at' => '2024-04-25 11:37:20',
            ),
            199 =>
            array (
                'id' => '01hwagqvrwahhvph7ykhvjjkb4',
                'model_name' => 'Organization',
                'name' => 'can-access Organization',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:37:34',
                'updated_at' => '2024-04-25 11:37:34',
            ),
            200 =>
            array (
                'id' => '01hwagrcfdva92xzjyg7my8ttq',
                'model_name' => 'OrganizationType',
                'name' => 'can-access OrganizationType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:37:51',
                'updated_at' => '2024-04-25 11:37:51',
            ),
            201 =>
            array (
                'id' => '01hwagrww2vm6wk01rdekffv1f',
                'model_name' => 'Permission',
                'name' => 'can-access Permission',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:38:08',
                'updated_at' => '2024-04-25 11:38:08',
            ),
            202 =>
            array (
                'id' => '01hwags8q0yagh8vnhc04hkvdb',
                'model_name' => 'Role',
                'name' => 'can-access Role',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:38:20',
                'updated_at' => '2024-04-25 11:38:20',
            ),
            203 =>
            array (
                'id' => '01hwagsrsp4arqn4fmmsmp09hc',
                'model_name' => 'StateType',
                'name' => 'can-access StateType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:38:37',
                'updated_at' => '2024-04-25 11:38:37',
            ),
            204 =>
            array (
                'id' => '01hwagt2jv24m7frp1n665n0f5',
                'model_name' => 'Team',
                'name' => 'can-access Team',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:38:47',
                'updated_at' => '2024-04-25 11:38:47',
            ),
            205 =>
            array (
                'id' => '01hwagtesszh9ravpbdzccgjba',
                'model_name' => 'Tenant',
                'name' => 'can-access Tenant',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:38:59',
                'updated_at' => '2024-04-25 11:38:59',
            ),
            206 =>
            array (
                'id' => '01hwagtx5f0nb7ethv5nge0fdy',
                'model_name' => 'Author',
                'name' => 'can-access Author',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:39:14',
                'updated_at' => '2024-04-25 11:39:14',
            ),
            207 =>
            array (
                'id' => '01hwagvdya30ajkenv9gzdv14y',
                'model_name' => 'Manuscript',
                'name' => 'can-access Manuscript',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:39:31',
                'updated_at' => '2024-04-25 11:39:31',
            ),
            208 =>
            array (
                'id' => '01hwagvx189rm0wdz64v0t777n',
                'model_name' => 'ManuscriptType',
                'name' => 'can-access ManuscriptType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:39:47',
                'updated_at' => '2024-04-25 11:39:47',
            ),
            209 =>
            array (
                'id' => '01hwagwm0dg8qxeq3yh8178a8q',
                'model_name' => 'Journal',
                'name' => 'can-access Journal',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:40:10',
                'updated_at' => '2024-04-25 11:40:10',
            ),
            210 =>
            array (
                'id' => '01hwagwxkrwd40q4dvbgsc2eyx',
                'model_name' => 'Task',
                'name' => 'can-access Task',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:40:20',
                'updated_at' => '2024-04-25 11:40:20',
            ),
            211 =>
            array (
                'id' => '01hwagxk3jv76j85mtg9718zh3',
                'model_name' => 'ManuscriptProgressTypeCategory',
                'name' => 'can-access ManuscriptProgressTypeCategory',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:40:42',
                'updated_at' => '2024-04-25 11:41:51',
            ),
            212 =>
            array (
                'id' => '01hwagz1hj54kwdmv9b4685vjn',
                'model_name' => 'ManuscriptProgressType',
                'name' => 'can-access ManuscriptProgressType',
                'guard_name' => 'web',
                'created_at' => '2024-04-25 11:41:30',
                'updated_at' => '2024-04-25 11:41:30',
            ),
        ));


    }
}
