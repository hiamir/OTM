<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HeroiconSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('heroicons')->delete();

        \DB::table('heroicons')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'academic-cap',
                'icon_solid' => 'heroicon-s-academic-cap',
                'icon_outline' => 'heroicon-o-academic-cap',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'adjustments-horizontal',
                'icon_solid' => 'heroicon-s-adjustments-horizontal',
                'icon_outline' => 'heroicon-o-adjustments-horizontal',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'adjustments-vertical',
                'icon_solid' => 'heroicon-s-adjustments-vertical',
                'icon_outline' => 'heroicon-o-adjustments-vertical',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'archive-box-arrow-down',
                'icon_solid' => 'heroicon-s-archive-box-arrow-down',
                'icon_outline' => 'heroicon-o-archive-box-arrow-down',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            4 =>
            array (
                'id' => 5,
                'name' => 'archive-box-x-mark',
                'icon_solid' => 'heroicon-s-archive-box-x-mark',
                'icon_outline' => 'heroicon-o-archive-box-x-mark',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            5 =>
            array (
                'id' => 6,
                'name' => 'archive-box',
                'icon_solid' => 'heroicon-s-archive-box',
                'icon_outline' => 'heroicon-o-archive-box',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            6 =>
            array (
                'id' => 7,
                'name' => 'arrow-down-circle',
                'icon_solid' => 'heroicon-s-arrow-down-circle',
                'icon_outline' => 'heroicon-o-arrow-down-circle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            7 =>
            array (
                'id' => 8,
                'name' => 'arrow-down-left',
                'icon_solid' => 'heroicon-s-arrow-down-left',
                'icon_outline' => 'heroicon-o-arrow-down-left',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            8 =>
            array (
                'id' => 9,
                'name' => 'arrow-down-on-square-stack',
                'icon_solid' => 'heroicon-s-arrow-down-on-square-stack',
                'icon_outline' => 'heroicon-o-arrow-down-on-square-stack',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            9 =>
            array (
                'id' => 10,
                'name' => 'arrow-down-on-square',
                'icon_solid' => 'heroicon-s-arrow-down-on-square',
                'icon_outline' => 'heroicon-o-arrow-down-on-square',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            10 =>
            array (
                'id' => 11,
                'name' => 'arrow-down-right',
                'icon_solid' => 'heroicon-s-arrow-down-right',
                'icon_outline' => 'heroicon-o-arrow-down-right',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            11 =>
            array (
                'id' => 12,
                'name' => 'arrow-down-tray',
                'icon_solid' => 'heroicon-s-arrow-down-tray',
                'icon_outline' => 'heroicon-o-arrow-down-tray',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            12 =>
            array (
                'id' => 13,
                'name' => 'arrow-down',
                'icon_solid' => 'heroicon-s-arrow-down',
                'icon_outline' => 'heroicon-o-arrow-down',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            13 =>
            array (
                'id' => 14,
                'name' => 'arrow-left-circle',
                'icon_solid' => 'heroicon-s-arrow-left-circle',
                'icon_outline' => 'heroicon-o-arrow-left-circle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            14 =>
            array (
                'id' => 15,
                'name' => 'arrow-left-end-on-rectangle',
                'icon_solid' => 'heroicon-s-arrow-left-end-on-rectangle',
                'icon_outline' => 'heroicon-o-arrow-left-end-on-rectangle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            15 =>
            array (
                'id' => 16,
                'name' => 'arrow-left-start-on-rectangle',
                'icon_solid' => 'heroicon-s-arrow-left-start-on-rectangle',
                'icon_outline' => 'heroicon-o-arrow-left-start-on-rectangle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            16 =>
            array (
                'id' => 17,
                'name' => 'arrow-left',
                'icon_solid' => 'heroicon-s-arrow-left',
                'icon_outline' => 'heroicon-o-arrow-left',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            17 =>
            array (
                'id' => 18,
                'name' => 'arrow-long-down',
                'icon_solid' => 'heroicon-s-arrow-long-down',
                'icon_outline' => 'heroicon-o-arrow-long-down',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            18 =>
            array (
                'id' => 19,
                'name' => 'arrow-long-left',
                'icon_solid' => 'heroicon-s-arrow-long-left',
                'icon_outline' => 'heroicon-o-arrow-long-left',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            19 =>
            array (
                'id' => 20,
                'name' => 'arrow-long-right',
                'icon_solid' => 'heroicon-s-arrow-long-right',
                'icon_outline' => 'heroicon-o-arrow-long-right',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            20 =>
            array (
                'id' => 21,
                'name' => 'arrow-long-up',
                'icon_solid' => 'heroicon-s-arrow-long-up',
                'icon_outline' => 'heroicon-o-arrow-long-up',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            21 =>
            array (
                'id' => 22,
                'name' => 'arrow-path-rounded-square',
                'icon_solid' => 'heroicon-s-arrow-path-rounded-square',
                'icon_outline' => 'heroicon-o-arrow-path-rounded-square',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            22 =>
            array (
                'id' => 23,
                'name' => 'arrow-path',
                'icon_solid' => 'heroicon-s-arrow-path',
                'icon_outline' => 'heroicon-o-arrow-path',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            23 =>
            array (
                'id' => 24,
                'name' => 'arrow-right-circle',
                'icon_solid' => 'heroicon-s-arrow-right-circle',
                'icon_outline' => 'heroicon-o-arrow-right-circle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            24 =>
            array (
                'id' => 25,
                'name' => 'arrow-right-end-on-rectangle',
                'icon_solid' => 'heroicon-s-arrow-right-end-on-rectangle',
                'icon_outline' => 'heroicon-o-arrow-right-end-on-rectangle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            25 =>
            array (
                'id' => 26,
                'name' => 'arrow-right-start-on-rectangle',
                'icon_solid' => 'heroicon-s-arrow-right-start-on-rectangle',
                'icon_outline' => 'heroicon-o-arrow-right-start-on-rectangle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            26 =>
            array (
                'id' => 27,
                'name' => 'arrow-right',
                'icon_solid' => 'heroicon-s-arrow-right',
                'icon_outline' => 'heroicon-o-arrow-right',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            27 =>
            array (
                'id' => 28,
                'name' => 'arrow-top-right-on-square',
                'icon_solid' => 'heroicon-s-arrow-top-right-on-square',
                'icon_outline' => 'heroicon-o-arrow-top-right-on-square',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            28 =>
            array (
                'id' => 29,
                'name' => 'arrow-trending-down',
                'icon_solid' => 'heroicon-s-arrow-trending-down',
                'icon_outline' => 'heroicon-o-arrow-trending-down',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            29 =>
            array (
                'id' => 30,
                'name' => 'arrow-trending-up',
                'icon_solid' => 'heroicon-s-arrow-trending-up',
                'icon_outline' => 'heroicon-o-arrow-trending-up',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            30 =>
            array (
                'id' => 31,
                'name' => 'arrow-up-circle',
                'icon_solid' => 'heroicon-s-arrow-up-circle',
                'icon_outline' => 'heroicon-o-arrow-up-circle',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            31 =>
            array (
                'id' => 32,
                'name' => 'arrow-up-left',
                'icon_solid' => 'heroicon-s-arrow-up-left',
                'icon_outline' => 'heroicon-o-arrow-up-left',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            32 =>
            array (
                'id' => 33,
                'name' => 'arrow-up-on-square-stack',
                'icon_solid' => 'heroicon-s-arrow-up-on-square-stack',
                'icon_outline' => 'heroicon-o-arrow-up-on-square-stack',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            33 =>
            array (
                'id' => 34,
                'name' => 'arrow-up-on-square',
                'icon_solid' => 'heroicon-s-arrow-up-on-square',
                'icon_outline' => 'heroicon-o-arrow-up-on-square',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            34 =>
            array (
                'id' => 35,
                'name' => 'arrow-up-right',
                'icon_solid' => 'heroicon-s-arrow-up-right',
                'icon_outline' => 'heroicon-o-arrow-up-right',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            35 =>
            array (
                'id' => 36,
                'name' => 'arrow-up-tray',
                'icon_solid' => 'heroicon-s-arrow-up-tray',
                'icon_outline' => 'heroicon-o-arrow-up-tray',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            36 =>
            array (
                'id' => 37,
                'name' => 'arrow-up',
                'icon_solid' => 'heroicon-s-arrow-up',
                'icon_outline' => 'heroicon-o-arrow-up',
                'created_at' => '2024-05-15 10:55:50',
                'updated_at' => '2024-05-15 10:55:50',
            ),
            37 =>
            array (
                'id' => 38,
                'name' => 'arrow-uturn-down',
                'icon_solid' => 'heroicon-s-arrow-uturn-down',
                'icon_outline' => 'heroicon-o-arrow-uturn-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            38 =>
            array (
                'id' => 39,
                'name' => 'arrow-uturn-left',
                'icon_solid' => 'heroicon-s-arrow-uturn-left',
                'icon_outline' => 'heroicon-o-arrow-uturn-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            39 =>
            array (
                'id' => 40,
                'name' => 'arrow-uturn-right',
                'icon_solid' => 'heroicon-s-arrow-uturn-right',
                'icon_outline' => 'heroicon-o-arrow-uturn-right',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            40 =>
            array (
                'id' => 41,
                'name' => 'arrow-uturn-up',
                'icon_solid' => 'heroicon-s-arrow-uturn-up',
                'icon_outline' => 'heroicon-o-arrow-uturn-up',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            41 =>
            array (
                'id' => 42,
                'name' => 'arrows-pointing-in',
                'icon_solid' => 'heroicon-s-arrows-pointing-in',
                'icon_outline' => 'heroicon-o-arrows-pointing-in',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            42 =>
            array (
                'id' => 43,
                'name' => 'arrows-pointing-out',
                'icon_solid' => 'heroicon-s-arrows-pointing-out',
                'icon_outline' => 'heroicon-o-arrows-pointing-out',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            43 =>
            array (
                'id' => 44,
                'name' => 'arrows-right-left',
                'icon_solid' => 'heroicon-s-arrows-right-left',
                'icon_outline' => 'heroicon-o-arrows-right-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            44 =>
            array (
                'id' => 45,
                'name' => 'arrows-up-down',
                'icon_solid' => 'heroicon-s-arrows-up-down',
                'icon_outline' => 'heroicon-o-arrows-up-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            45 =>
            array (
                'id' => 46,
                'name' => 'at-symbol',
                'icon_solid' => 'heroicon-s-at-symbol',
                'icon_outline' => 'heroicon-o-at-symbol',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            46 =>
            array (
                'id' => 47,
                'name' => 'backspace',
                'icon_solid' => 'heroicon-s-backspace',
                'icon_outline' => 'heroicon-o-backspace',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            47 =>
            array (
                'id' => 48,
                'name' => 'backward',
                'icon_solid' => 'heroicon-s-backward',
                'icon_outline' => 'heroicon-o-backward',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            48 =>
            array (
                'id' => 49,
                'name' => 'banknotes',
                'icon_solid' => 'heroicon-s-banknotes',
                'icon_outline' => 'heroicon-o-banknotes',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            49 =>
            array (
                'id' => 50,
                'name' => 'bars-2',
                'icon_solid' => 'heroicon-s-bars-2',
                'icon_outline' => 'heroicon-o-bars-2',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            50 =>
            array (
                'id' => 51,
                'name' => 'bars-3-bottom-left',
                'icon_solid' => 'heroicon-s-bars-3-bottom-left',
                'icon_outline' => 'heroicon-o-bars-3-bottom-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            51 =>
            array (
                'id' => 52,
                'name' => 'bars-3-bottom-right',
                'icon_solid' => 'heroicon-s-bars-3-bottom-right',
                'icon_outline' => 'heroicon-o-bars-3-bottom-right',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            52 =>
            array (
                'id' => 53,
                'name' => 'bars-3-center-left',
                'icon_solid' => 'heroicon-s-bars-3-center-left',
                'icon_outline' => 'heroicon-o-bars-3-center-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            53 =>
            array (
                'id' => 54,
                'name' => 'bars-3',
                'icon_solid' => 'heroicon-s-bars-3',
                'icon_outline' => 'heroicon-o-bars-3',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            54 =>
            array (
                'id' => 55,
                'name' => 'bars-4',
                'icon_solid' => 'heroicon-s-bars-4',
                'icon_outline' => 'heroicon-o-bars-4',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            55 =>
            array (
                'id' => 56,
                'name' => 'bars-arrow-down',
                'icon_solid' => 'heroicon-s-bars-arrow-down',
                'icon_outline' => 'heroicon-o-bars-arrow-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            56 =>
            array (
                'id' => 57,
                'name' => 'bars-arrow-up',
                'icon_solid' => 'heroicon-s-bars-arrow-up',
                'icon_outline' => 'heroicon-o-bars-arrow-up',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            57 =>
            array (
                'id' => 58,
                'name' => 'battery-0',
                'icon_solid' => 'heroicon-s-battery-0',
                'icon_outline' => 'heroicon-o-battery-0',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            58 =>
            array (
                'id' => 59,
                'name' => 'battery-100',
                'icon_solid' => 'heroicon-s-battery-100',
                'icon_outline' => 'heroicon-o-battery-100',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            59 =>
            array (
                'id' => 60,
                'name' => 'battery-50',
                'icon_solid' => 'heroicon-s-battery-50',
                'icon_outline' => 'heroicon-o-battery-50',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            60 =>
            array (
                'id' => 61,
                'name' => 'beaker',
                'icon_solid' => 'heroicon-s-beaker',
                'icon_outline' => 'heroicon-o-beaker',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            61 =>
            array (
                'id' => 62,
                'name' => 'bell-alert',
                'icon_solid' => 'heroicon-s-bell-alert',
                'icon_outline' => 'heroicon-o-bell-alert',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            62 =>
            array (
                'id' => 63,
                'name' => 'bell-slash',
                'icon_solid' => 'heroicon-s-bell-slash',
                'icon_outline' => 'heroicon-o-bell-slash',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            63 =>
            array (
                'id' => 64,
                'name' => 'bell-snooze',
                'icon_solid' => 'heroicon-s-bell-snooze',
                'icon_outline' => 'heroicon-o-bell-snooze',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            64 =>
            array (
                'id' => 65,
                'name' => 'bell',
                'icon_solid' => 'heroicon-s-bell',
                'icon_outline' => 'heroicon-o-bell',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            65 =>
            array (
                'id' => 66,
                'name' => 'bolt-slash',
                'icon_solid' => 'heroicon-s-bolt-slash',
                'icon_outline' => 'heroicon-o-bolt-slash',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            66 =>
            array (
                'id' => 67,
                'name' => 'bolt',
                'icon_solid' => 'heroicon-s-bolt',
                'icon_outline' => 'heroicon-o-bolt',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            67 =>
            array (
                'id' => 68,
                'name' => 'book-open',
                'icon_solid' => 'heroicon-s-book-open',
                'icon_outline' => 'heroicon-o-book-open',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            68 =>
            array (
                'id' => 69,
                'name' => 'bookmark-slash',
                'icon_solid' => 'heroicon-s-bookmark-slash',
                'icon_outline' => 'heroicon-o-bookmark-slash',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            69 =>
            array (
                'id' => 70,
                'name' => 'bookmark-square',
                'icon_solid' => 'heroicon-s-bookmark-square',
                'icon_outline' => 'heroicon-o-bookmark-square',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            70 =>
            array (
                'id' => 71,
                'name' => 'bookmark',
                'icon_solid' => 'heroicon-s-bookmark',
                'icon_outline' => 'heroicon-o-bookmark',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            71 =>
            array (
                'id' => 72,
                'name' => 'briefcase',
                'icon_solid' => 'heroicon-s-briefcase',
                'icon_outline' => 'heroicon-o-briefcase',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            72 =>
            array (
                'id' => 73,
                'name' => 'bug-ant',
                'icon_solid' => 'heroicon-s-bug-ant',
                'icon_outline' => 'heroicon-o-bug-ant',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            73 =>
            array (
                'id' => 74,
                'name' => 'building-library',
                'icon_solid' => 'heroicon-s-building-library',
                'icon_outline' => 'heroicon-o-building-library',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            74 =>
            array (
                'id' => 75,
                'name' => 'building-office-2',
                'icon_solid' => 'heroicon-s-building-office-2',
                'icon_outline' => 'heroicon-o-building-office-2',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            75 =>
            array (
                'id' => 76,
                'name' => 'building-office',
                'icon_solid' => 'heroicon-s-building-office',
                'icon_outline' => 'heroicon-o-building-office',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            76 =>
            array (
                'id' => 77,
                'name' => 'building-storefront',
                'icon_solid' => 'heroicon-s-building-storefront',
                'icon_outline' => 'heroicon-o-building-storefront',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            77 =>
            array (
                'id' => 78,
                'name' => 'cake',
                'icon_solid' => 'heroicon-s-cake',
                'icon_outline' => 'heroicon-o-cake',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            78 =>
            array (
                'id' => 79,
                'name' => 'calculator',
                'icon_solid' => 'heroicon-s-calculator',
                'icon_outline' => 'heroicon-o-calculator',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            79 =>
            array (
                'id' => 80,
                'name' => 'calendar-days',
                'icon_solid' => 'heroicon-s-calendar-days',
                'icon_outline' => 'heroicon-o-calendar-days',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            80 =>
            array (
                'id' => 81,
                'name' => 'calendar',
                'icon_solid' => 'heroicon-s-calendar',
                'icon_outline' => 'heroicon-o-calendar',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            81 =>
            array (
                'id' => 82,
                'name' => 'camera',
                'icon_solid' => 'heroicon-s-camera',
                'icon_outline' => 'heroicon-o-camera',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            82 =>
            array (
                'id' => 83,
                'name' => 'chart-bar-square',
                'icon_solid' => 'heroicon-s-chart-bar-square',
                'icon_outline' => 'heroicon-o-chart-bar-square',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            83 =>
            array (
                'id' => 84,
                'name' => 'chart-bar',
                'icon_solid' => 'heroicon-s-chart-bar',
                'icon_outline' => 'heroicon-o-chart-bar',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            84 =>
            array (
                'id' => 85,
                'name' => 'chart-pie',
                'icon_solid' => 'heroicon-s-chart-pie',
                'icon_outline' => 'heroicon-o-chart-pie',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            85 =>
            array (
                'id' => 86,
                'name' => 'chat-bubble-bottom-center-text',
                'icon_solid' => 'heroicon-s-chat-bubble-bottom-center-text',
                'icon_outline' => 'heroicon-o-chat-bubble-bottom-center-text',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            86 =>
            array (
                'id' => 87,
                'name' => 'chat-bubble-bottom-center',
                'icon_solid' => 'heroicon-s-chat-bubble-bottom-center',
                'icon_outline' => 'heroicon-o-chat-bubble-bottom-center',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            87 =>
            array (
                'id' => 88,
                'name' => 'chat-bubble-left-ellipsis',
                'icon_solid' => 'heroicon-s-chat-bubble-left-ellipsis',
                'icon_outline' => 'heroicon-o-chat-bubble-left-ellipsis',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            88 =>
            array (
                'id' => 89,
                'name' => 'chat-bubble-left-right',
                'icon_solid' => 'heroicon-s-chat-bubble-left-right',
                'icon_outline' => 'heroicon-o-chat-bubble-left-right',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            89 =>
            array (
                'id' => 90,
                'name' => 'chat-bubble-left',
                'icon_solid' => 'heroicon-s-chat-bubble-left',
                'icon_outline' => 'heroicon-o-chat-bubble-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            90 =>
            array (
                'id' => 91,
                'name' => 'chat-bubble-oval-left-ellipsis',
                'icon_solid' => 'heroicon-s-chat-bubble-oval-left-ellipsis',
                'icon_outline' => 'heroicon-o-chat-bubble-oval-left-ellipsis',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            91 =>
            array (
                'id' => 92,
                'name' => 'chat-bubble-oval-left',
                'icon_solid' => 'heroicon-s-chat-bubble-oval-left',
                'icon_outline' => 'heroicon-o-chat-bubble-oval-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            92 =>
            array (
                'id' => 93,
                'name' => 'check-badge',
                'icon_solid' => 'heroicon-s-check-badge',
                'icon_outline' => 'heroicon-o-check-badge',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            93 =>
            array (
                'id' => 94,
                'name' => 'check-circle',
                'icon_solid' => 'heroicon-s-check-circle',
                'icon_outline' => 'heroicon-o-check-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            94 =>
            array (
                'id' => 95,
                'name' => 'check',
                'icon_solid' => 'heroicon-s-check',
                'icon_outline' => 'heroicon-o-check',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            95 =>
            array (
                'id' => 96,
                'name' => 'chevron-double-down',
                'icon_solid' => 'heroicon-s-chevron-double-down',
                'icon_outline' => 'heroicon-o-chevron-double-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            96 =>
            array (
                'id' => 97,
                'name' => 'chevron-double-left',
                'icon_solid' => 'heroicon-s-chevron-double-left',
                'icon_outline' => 'heroicon-o-chevron-double-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            97 =>
            array (
                'id' => 98,
                'name' => 'chevron-double-right',
                'icon_solid' => 'heroicon-s-chevron-double-right',
                'icon_outline' => 'heroicon-o-chevron-double-right',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            98 =>
            array (
                'id' => 99,
                'name' => 'chevron-double-up',
                'icon_solid' => 'heroicon-s-chevron-double-up',
                'icon_outline' => 'heroicon-o-chevron-double-up',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            99 =>
            array (
                'id' => 100,
                'name' => 'chevron-down',
                'icon_solid' => 'heroicon-s-chevron-down',
                'icon_outline' => 'heroicon-o-chevron-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            100 =>
            array (
                'id' => 101,
                'name' => 'chevron-left',
                'icon_solid' => 'heroicon-s-chevron-left',
                'icon_outline' => 'heroicon-o-chevron-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            101 =>
            array (
                'id' => 102,
                'name' => 'chevron-right',
                'icon_solid' => 'heroicon-s-chevron-right',
                'icon_outline' => 'heroicon-o-chevron-right',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            102 =>
            array (
                'id' => 103,
                'name' => 'chevron-up-down',
                'icon_solid' => 'heroicon-s-chevron-up-down',
                'icon_outline' => 'heroicon-o-chevron-up-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            103 =>
            array (
                'id' => 104,
                'name' => 'chevron-up',
                'icon_solid' => 'heroicon-s-chevron-up',
                'icon_outline' => 'heroicon-o-chevron-up',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            104 =>
            array (
                'id' => 105,
                'name' => 'circle-stack',
                'icon_solid' => 'heroicon-s-circle-stack',
                'icon_outline' => 'heroicon-o-circle-stack',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            105 =>
            array (
                'id' => 106,
                'name' => 'clipboard-document-check',
                'icon_solid' => 'heroicon-s-clipboard-document-check',
                'icon_outline' => 'heroicon-o-clipboard-document-check',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            106 =>
            array (
                'id' => 107,
                'name' => 'clipboard-document-list',
                'icon_solid' => 'heroicon-s-clipboard-document-list',
                'icon_outline' => 'heroicon-o-clipboard-document-list',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            107 =>
            array (
                'id' => 108,
                'name' => 'clipboard-document',
                'icon_solid' => 'heroicon-s-clipboard-document',
                'icon_outline' => 'heroicon-o-clipboard-document',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            108 =>
            array (
                'id' => 109,
                'name' => 'clipboard',
                'icon_solid' => 'heroicon-s-clipboard',
                'icon_outline' => 'heroicon-o-clipboard',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            109 =>
            array (
                'id' => 110,
                'name' => 'clock',
                'icon_solid' => 'heroicon-s-clock',
                'icon_outline' => 'heroicon-o-clock',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            110 =>
            array (
                'id' => 111,
                'name' => 'cloud-arrow-down',
                'icon_solid' => 'heroicon-s-cloud-arrow-down',
                'icon_outline' => 'heroicon-o-cloud-arrow-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            111 =>
            array (
                'id' => 112,
                'name' => 'cloud-arrow-up',
                'icon_solid' => 'heroicon-s-cloud-arrow-up',
                'icon_outline' => 'heroicon-o-cloud-arrow-up',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            112 =>
            array (
                'id' => 113,
                'name' => 'cloud',
                'icon_solid' => 'heroicon-s-cloud',
                'icon_outline' => 'heroicon-o-cloud',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            113 =>
            array (
                'id' => 114,
                'name' => 'code-bracket-square',
                'icon_solid' => 'heroicon-s-code-bracket-square',
                'icon_outline' => 'heroicon-o-code-bracket-square',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            114 =>
            array (
                'id' => 115,
                'name' => 'code-bracket',
                'icon_solid' => 'heroicon-s-code-bracket',
                'icon_outline' => 'heroicon-o-code-bracket',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            115 =>
            array (
                'id' => 116,
                'name' => 'cog-6-tooth',
                'icon_solid' => 'heroicon-s-cog-6-tooth',
                'icon_outline' => 'heroicon-o-cog-6-tooth',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            116 =>
            array (
                'id' => 117,
                'name' => 'cog-8-tooth',
                'icon_solid' => 'heroicon-s-cog-8-tooth',
                'icon_outline' => 'heroicon-o-cog-8-tooth',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            117 =>
            array (
                'id' => 118,
                'name' => 'cog',
                'icon_solid' => 'heroicon-s-cog',
                'icon_outline' => 'heroicon-o-cog',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            118 =>
            array (
                'id' => 119,
                'name' => 'command-line',
                'icon_solid' => 'heroicon-s-command-line',
                'icon_outline' => 'heroicon-o-command-line',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            119 =>
            array (
                'id' => 120,
                'name' => 'computer-desktop',
                'icon_solid' => 'heroicon-s-computer-desktop',
                'icon_outline' => 'heroicon-o-computer-desktop',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            120 =>
            array (
                'id' => 121,
                'name' => 'cpu-chip',
                'icon_solid' => 'heroicon-s-cpu-chip',
                'icon_outline' => 'heroicon-o-cpu-chip',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            121 =>
            array (
                'id' => 122,
                'name' => 'credit-card',
                'icon_solid' => 'heroicon-s-credit-card',
                'icon_outline' => 'heroicon-o-credit-card',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            122 =>
            array (
                'id' => 123,
                'name' => 'cube-transparent',
                'icon_solid' => 'heroicon-s-cube-transparent',
                'icon_outline' => 'heroicon-o-cube-transparent',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            123 =>
            array (
                'id' => 124,
                'name' => 'cube',
                'icon_solid' => 'heroicon-s-cube',
                'icon_outline' => 'heroicon-o-cube',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            124 =>
            array (
                'id' => 125,
                'name' => 'currency-bangladeshi',
                'icon_solid' => 'heroicon-s-currency-bangladeshi',
                'icon_outline' => 'heroicon-o-currency-bangladeshi',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            125 =>
            array (
                'id' => 126,
                'name' => 'currency-dollar',
                'icon_solid' => 'heroicon-s-currency-dollar',
                'icon_outline' => 'heroicon-o-currency-dollar',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            126 =>
            array (
                'id' => 127,
                'name' => 'currency-euro',
                'icon_solid' => 'heroicon-s-currency-euro',
                'icon_outline' => 'heroicon-o-currency-euro',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            127 =>
            array (
                'id' => 128,
                'name' => 'currency-pound',
                'icon_solid' => 'heroicon-s-currency-pound',
                'icon_outline' => 'heroicon-o-currency-pound',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            128 =>
            array (
                'id' => 129,
                'name' => 'currency-rupee',
                'icon_solid' => 'heroicon-s-currency-rupee',
                'icon_outline' => 'heroicon-o-currency-rupee',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            129 =>
            array (
                'id' => 130,
                'name' => 'currency-yen',
                'icon_solid' => 'heroicon-s-currency-yen',
                'icon_outline' => 'heroicon-o-currency-yen',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            130 =>
            array (
                'id' => 131,
                'name' => 'cursor-arrow-rays',
                'icon_solid' => 'heroicon-s-cursor-arrow-rays',
                'icon_outline' => 'heroicon-o-cursor-arrow-rays',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            131 =>
            array (
                'id' => 132,
                'name' => 'cursor-arrow-ripple',
                'icon_solid' => 'heroicon-s-cursor-arrow-ripple',
                'icon_outline' => 'heroicon-o-cursor-arrow-ripple',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            132 =>
            array (
                'id' => 133,
                'name' => 'device-phone-mobile',
                'icon_solid' => 'heroicon-s-device-phone-mobile',
                'icon_outline' => 'heroicon-o-device-phone-mobile',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            133 =>
            array (
                'id' => 134,
                'name' => 'device-tablet',
                'icon_solid' => 'heroicon-s-device-tablet',
                'icon_outline' => 'heroicon-o-device-tablet',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            134 =>
            array (
                'id' => 135,
                'name' => 'document-arrow-down',
                'icon_solid' => 'heroicon-s-document-arrow-down',
                'icon_outline' => 'heroicon-o-document-arrow-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            135 =>
            array (
                'id' => 136,
                'name' => 'document-arrow-up',
                'icon_solid' => 'heroicon-s-document-arrow-up',
                'icon_outline' => 'heroicon-o-document-arrow-up',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            136 =>
            array (
                'id' => 137,
                'name' => 'document-chart-bar',
                'icon_solid' => 'heroicon-s-document-chart-bar',
                'icon_outline' => 'heroicon-o-document-chart-bar',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            137 =>
            array (
                'id' => 138,
                'name' => 'document-check',
                'icon_solid' => 'heroicon-s-document-check',
                'icon_outline' => 'heroicon-o-document-check',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            138 =>
            array (
                'id' => 139,
                'name' => 'document-duplicate',
                'icon_solid' => 'heroicon-s-document-duplicate',
                'icon_outline' => 'heroicon-o-document-duplicate',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            139 =>
            array (
                'id' => 140,
                'name' => 'document-magnifying-glass',
                'icon_solid' => 'heroicon-s-document-magnifying-glass',
                'icon_outline' => 'heroicon-o-document-magnifying-glass',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            140 =>
            array (
                'id' => 141,
                'name' => 'document-minus',
                'icon_solid' => 'heroicon-s-document-minus',
                'icon_outline' => 'heroicon-o-document-minus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            141 =>
            array (
                'id' => 142,
                'name' => 'document-plus',
                'icon_solid' => 'heroicon-s-document-plus',
                'icon_outline' => 'heroicon-o-document-plus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            142 =>
            array (
                'id' => 143,
                'name' => 'document-text',
                'icon_solid' => 'heroicon-s-document-text',
                'icon_outline' => 'heroicon-o-document-text',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            143 =>
            array (
                'id' => 144,
                'name' => 'document',
                'icon_solid' => 'heroicon-s-document',
                'icon_outline' => 'heroicon-o-document',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            144 =>
            array (
                'id' => 145,
                'name' => 'ellipsis-horizontal-circle',
                'icon_solid' => 'heroicon-s-ellipsis-horizontal-circle',
                'icon_outline' => 'heroicon-o-ellipsis-horizontal-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            145 =>
            array (
                'id' => 146,
                'name' => 'ellipsis-horizontal',
                'icon_solid' => 'heroicon-s-ellipsis-horizontal',
                'icon_outline' => 'heroicon-o-ellipsis-horizontal',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            146 =>
            array (
                'id' => 147,
                'name' => 'ellipsis-vertical',
                'icon_solid' => 'heroicon-s-ellipsis-vertical',
                'icon_outline' => 'heroicon-o-ellipsis-vertical',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            147 =>
            array (
                'id' => 148,
                'name' => 'envelope-open',
                'icon_solid' => 'heroicon-s-envelope-open',
                'icon_outline' => 'heroicon-o-envelope-open',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            148 =>
            array (
                'id' => 149,
                'name' => 'envelope',
                'icon_solid' => 'heroicon-s-envelope',
                'icon_outline' => 'heroicon-o-envelope',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            149 =>
            array (
                'id' => 150,
                'name' => 'exclamation-circle',
                'icon_solid' => 'heroicon-s-exclamation-circle',
                'icon_outline' => 'heroicon-o-exclamation-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            150 =>
            array (
                'id' => 151,
                'name' => 'exclamation-triangle',
                'icon_solid' => 'heroicon-s-exclamation-triangle',
                'icon_outline' => 'heroicon-o-exclamation-triangle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            151 =>
            array (
                'id' => 152,
                'name' => 'eye-dropper',
                'icon_solid' => 'heroicon-s-eye-dropper',
                'icon_outline' => 'heroicon-o-eye-dropper',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            152 =>
            array (
                'id' => 153,
                'name' => 'eye-slash',
                'icon_solid' => 'heroicon-s-eye-slash',
                'icon_outline' => 'heroicon-o-eye-slash',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            153 =>
            array (
                'id' => 154,
                'name' => 'eye',
                'icon_solid' => 'heroicon-s-eye',
                'icon_outline' => 'heroicon-o-eye',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            154 =>
            array (
                'id' => 155,
                'name' => 'face-frown',
                'icon_solid' => 'heroicon-s-face-frown',
                'icon_outline' => 'heroicon-o-face-frown',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            155 =>
            array (
                'id' => 156,
                'name' => 'face-smile',
                'icon_solid' => 'heroicon-s-face-smile',
                'icon_outline' => 'heroicon-o-face-smile',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            156 =>
            array (
                'id' => 157,
                'name' => 'film',
                'icon_solid' => 'heroicon-s-film',
                'icon_outline' => 'heroicon-o-film',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            157 =>
            array (
                'id' => 158,
                'name' => 'finger-print',
                'icon_solid' => 'heroicon-s-finger-print',
                'icon_outline' => 'heroicon-o-finger-print',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            158 =>
            array (
                'id' => 159,
                'name' => 'fire',
                'icon_solid' => 'heroicon-s-fire',
                'icon_outline' => 'heroicon-o-fire',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            159 =>
            array (
                'id' => 160,
                'name' => 'flag',
                'icon_solid' => 'heroicon-s-flag',
                'icon_outline' => 'heroicon-o-flag',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            160 =>
            array (
                'id' => 161,
                'name' => 'folder-arrow-down',
                'icon_solid' => 'heroicon-s-folder-arrow-down',
                'icon_outline' => 'heroicon-o-folder-arrow-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            161 =>
            array (
                'id' => 162,
                'name' => 'folder-minus',
                'icon_solid' => 'heroicon-s-folder-minus',
                'icon_outline' => 'heroicon-o-folder-minus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            162 =>
            array (
                'id' => 163,
                'name' => 'folder-open',
                'icon_solid' => 'heroicon-s-folder-open',
                'icon_outline' => 'heroicon-o-folder-open',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            163 =>
            array (
                'id' => 164,
                'name' => 'folder-plus',
                'icon_solid' => 'heroicon-s-folder-plus',
                'icon_outline' => 'heroicon-o-folder-plus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            164 =>
            array (
                'id' => 165,
                'name' => 'folder',
                'icon_solid' => 'heroicon-s-folder',
                'icon_outline' => 'heroicon-o-folder',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            165 =>
            array (
                'id' => 166,
                'name' => 'forward',
                'icon_solid' => 'heroicon-s-forward',
                'icon_outline' => 'heroicon-o-forward',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            166 =>
            array (
                'id' => 167,
                'name' => 'funnel',
                'icon_solid' => 'heroicon-s-funnel',
                'icon_outline' => 'heroicon-o-funnel',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            167 =>
            array (
                'id' => 168,
                'name' => 'gif',
                'icon_solid' => 'heroicon-s-gif',
                'icon_outline' => 'heroicon-o-gif',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            168 =>
            array (
                'id' => 169,
                'name' => 'gift-top',
                'icon_solid' => 'heroicon-s-gift-top',
                'icon_outline' => 'heroicon-o-gift-top',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            169 =>
            array (
                'id' => 170,
                'name' => 'gift',
                'icon_solid' => 'heroicon-s-gift',
                'icon_outline' => 'heroicon-o-gift',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            170 =>
            array (
                'id' => 171,
                'name' => 'globe-alt',
                'icon_solid' => 'heroicon-s-globe-alt',
                'icon_outline' => 'heroicon-o-globe-alt',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            171 =>
            array (
                'id' => 172,
                'name' => 'globe-americas',
                'icon_solid' => 'heroicon-s-globe-americas',
                'icon_outline' => 'heroicon-o-globe-americas',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            172 =>
            array (
                'id' => 173,
                'name' => 'globe-asia-australia',
                'icon_solid' => 'heroicon-s-globe-asia-australia',
                'icon_outline' => 'heroicon-o-globe-asia-australia',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            173 =>
            array (
                'id' => 174,
                'name' => 'globe-europe-africa',
                'icon_solid' => 'heroicon-s-globe-europe-africa',
                'icon_outline' => 'heroicon-o-globe-europe-africa',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            174 =>
            array (
                'id' => 175,
                'name' => 'hand-raised',
                'icon_solid' => 'heroicon-s-hand-raised',
                'icon_outline' => 'heroicon-o-hand-raised',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            175 =>
            array (
                'id' => 176,
                'name' => 'hand-thumb-down',
                'icon_solid' => 'heroicon-s-hand-thumb-down',
                'icon_outline' => 'heroicon-o-hand-thumb-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            176 =>
            array (
                'id' => 177,
                'name' => 'hand-thumb-up',
                'icon_solid' => 'heroicon-s-hand-thumb-up',
                'icon_outline' => 'heroicon-o-hand-thumb-up',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            177 =>
            array (
                'id' => 178,
                'name' => 'hashtag',
                'icon_solid' => 'heroicon-s-hashtag',
                'icon_outline' => 'heroicon-o-hashtag',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            178 =>
            array (
                'id' => 179,
                'name' => 'heart',
                'icon_solid' => 'heroicon-s-heart',
                'icon_outline' => 'heroicon-o-heart',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            179 =>
            array (
                'id' => 180,
                'name' => 'home-modern',
                'icon_solid' => 'heroicon-s-home-modern',
                'icon_outline' => 'heroicon-o-home-modern',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            180 =>
            array (
                'id' => 181,
                'name' => 'home',
                'icon_solid' => 'heroicon-s-home',
                'icon_outline' => 'heroicon-o-home',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            181 =>
            array (
                'id' => 182,
                'name' => 'identification',
                'icon_solid' => 'heroicon-s-identification',
                'icon_outline' => 'heroicon-o-identification',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            182 =>
            array (
                'id' => 183,
                'name' => 'inbox-arrow-down',
                'icon_solid' => 'heroicon-s-inbox-arrow-down',
                'icon_outline' => 'heroicon-o-inbox-arrow-down',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            183 =>
            array (
                'id' => 184,
                'name' => 'inbox-stack',
                'icon_solid' => 'heroicon-s-inbox-stack',
                'icon_outline' => 'heroicon-o-inbox-stack',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            184 =>
            array (
                'id' => 185,
                'name' => 'inbox',
                'icon_solid' => 'heroicon-s-inbox',
                'icon_outline' => 'heroicon-o-inbox',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            185 =>
            array (
                'id' => 186,
                'name' => 'information-circle',
                'icon_solid' => 'heroicon-s-information-circle',
                'icon_outline' => 'heroicon-o-information-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            186 =>
            array (
                'id' => 187,
                'name' => 'key',
                'icon_solid' => 'heroicon-s-key',
                'icon_outline' => 'heroicon-o-key',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            187 =>
            array (
                'id' => 188,
                'name' => 'language',
                'icon_solid' => 'heroicon-s-language',
                'icon_outline' => 'heroicon-o-language',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            188 =>
            array (
                'id' => 189,
                'name' => 'lifebuoy',
                'icon_solid' => 'heroicon-s-lifebuoy',
                'icon_outline' => 'heroicon-o-lifebuoy',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            189 =>
            array (
                'id' => 190,
                'name' => 'light-bulb',
                'icon_solid' => 'heroicon-s-light-bulb',
                'icon_outline' => 'heroicon-o-light-bulb',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            190 =>
            array (
                'id' => 191,
                'name' => 'link',
                'icon_solid' => 'heroicon-s-link',
                'icon_outline' => 'heroicon-o-link',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            191 =>
            array (
                'id' => 192,
                'name' => 'list-bullet',
                'icon_solid' => 'heroicon-s-list-bullet',
                'icon_outline' => 'heroicon-o-list-bullet',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            192 =>
            array (
                'id' => 193,
                'name' => 'lock-closed',
                'icon_solid' => 'heroicon-s-lock-closed',
                'icon_outline' => 'heroicon-o-lock-closed',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            193 =>
            array (
                'id' => 194,
                'name' => 'lock-open',
                'icon_solid' => 'heroicon-s-lock-open',
                'icon_outline' => 'heroicon-o-lock-open',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            194 =>
            array (
                'id' => 195,
                'name' => 'magnifying-glass-circle',
                'icon_solid' => 'heroicon-s-magnifying-glass-circle',
                'icon_outline' => 'heroicon-o-magnifying-glass-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            195 =>
            array (
                'id' => 196,
                'name' => 'magnifying-glass-minus',
                'icon_solid' => 'heroicon-s-magnifying-glass-minus',
                'icon_outline' => 'heroicon-o-magnifying-glass-minus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            196 =>
            array (
                'id' => 197,
                'name' => 'magnifying-glass-plus',
                'icon_solid' => 'heroicon-s-magnifying-glass-plus',
                'icon_outline' => 'heroicon-o-magnifying-glass-plus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            197 =>
            array (
                'id' => 198,
                'name' => 'magnifying-glass',
                'icon_solid' => 'heroicon-s-magnifying-glass',
                'icon_outline' => 'heroicon-o-magnifying-glass',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            198 =>
            array (
                'id' => 199,
                'name' => 'map-pin',
                'icon_solid' => 'heroicon-s-map-pin',
                'icon_outline' => 'heroicon-o-map-pin',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            199 =>
            array (
                'id' => 200,
                'name' => 'map',
                'icon_solid' => 'heroicon-s-map',
                'icon_outline' => 'heroicon-o-map',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            200 =>
            array (
                'id' => 201,
                'name' => 'megaphone',
                'icon_solid' => 'heroicon-s-megaphone',
                'icon_outline' => 'heroicon-o-megaphone',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            201 =>
            array (
                'id' => 202,
                'name' => 'microphone',
                'icon_solid' => 'heroicon-s-microphone',
                'icon_outline' => 'heroicon-o-microphone',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            202 =>
            array (
                'id' => 203,
                'name' => 'minus-circle',
                'icon_solid' => 'heroicon-s-minus-circle',
                'icon_outline' => 'heroicon-o-minus-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            203 =>
            array (
                'id' => 204,
                'name' => 'minus',
                'icon_solid' => 'heroicon-s-minus',
                'icon_outline' => 'heroicon-o-minus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            204 =>
            array (
                'id' => 205,
                'name' => 'moon',
                'icon_solid' => 'heroicon-s-moon',
                'icon_outline' => 'heroicon-o-moon',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            205 =>
            array (
                'id' => 206,
                'name' => 'musical-note',
                'icon_solid' => 'heroicon-s-musical-note',
                'icon_outline' => 'heroicon-o-musical-note',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            206 =>
            array (
                'id' => 207,
                'name' => 'newspaper',
                'icon_solid' => 'heroicon-s-newspaper',
                'icon_outline' => 'heroicon-o-newspaper',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            207 =>
            array (
                'id' => 208,
                'name' => 'no-symbol',
                'icon_solid' => 'heroicon-s-no-symbol',
                'icon_outline' => 'heroicon-o-no-symbol',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            208 =>
            array (
                'id' => 209,
                'name' => 'paint-brush',
                'icon_solid' => 'heroicon-s-paint-brush',
                'icon_outline' => 'heroicon-o-paint-brush',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            209 =>
            array (
                'id' => 210,
                'name' => 'paper-airplane',
                'icon_solid' => 'heroicon-s-paper-airplane',
                'icon_outline' => 'heroicon-o-paper-airplane',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            210 =>
            array (
                'id' => 211,
                'name' => 'paper-clip',
                'icon_solid' => 'heroicon-s-paper-clip',
                'icon_outline' => 'heroicon-o-paper-clip',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            211 =>
            array (
                'id' => 212,
                'name' => 'pause-circle',
                'icon_solid' => 'heroicon-s-pause-circle',
                'icon_outline' => 'heroicon-o-pause-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            212 =>
            array (
                'id' => 213,
                'name' => 'pause',
                'icon_solid' => 'heroicon-s-pause',
                'icon_outline' => 'heroicon-o-pause',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            213 =>
            array (
                'id' => 214,
                'name' => 'pencil-square',
                'icon_solid' => 'heroicon-s-pencil-square',
                'icon_outline' => 'heroicon-o-pencil-square',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            214 =>
            array (
                'id' => 215,
                'name' => 'pencil',
                'icon_solid' => 'heroicon-s-pencil',
                'icon_outline' => 'heroicon-o-pencil',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            215 =>
            array (
                'id' => 216,
                'name' => 'phone-arrow-down-left',
                'icon_solid' => 'heroicon-s-phone-arrow-down-left',
                'icon_outline' => 'heroicon-o-phone-arrow-down-left',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            216 =>
            array (
                'id' => 217,
                'name' => 'phone-arrow-up-right',
                'icon_solid' => 'heroicon-s-phone-arrow-up-right',
                'icon_outline' => 'heroicon-o-phone-arrow-up-right',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            217 =>
            array (
                'id' => 218,
                'name' => 'phone-x-mark',
                'icon_solid' => 'heroicon-s-phone-x-mark',
                'icon_outline' => 'heroicon-o-phone-x-mark',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            218 =>
            array (
                'id' => 219,
                'name' => 'phone',
                'icon_solid' => 'heroicon-s-phone',
                'icon_outline' => 'heroicon-o-phone',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            219 =>
            array (
                'id' => 220,
                'name' => 'photo',
                'icon_solid' => 'heroicon-s-photo',
                'icon_outline' => 'heroicon-o-photo',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            220 =>
            array (
                'id' => 221,
                'name' => 'play-circle',
                'icon_solid' => 'heroicon-s-play-circle',
                'icon_outline' => 'heroicon-o-play-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            221 =>
            array (
                'id' => 222,
                'name' => 'play-pause',
                'icon_solid' => 'heroicon-s-play-pause',
                'icon_outline' => 'heroicon-o-play-pause',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            222 =>
            array (
                'id' => 223,
                'name' => 'play',
                'icon_solid' => 'heroicon-s-play',
                'icon_outline' => 'heroicon-o-play',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            223 =>
            array (
                'id' => 224,
                'name' => 'plus-circle',
                'icon_solid' => 'heroicon-s-plus-circle',
                'icon_outline' => 'heroicon-o-plus-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            224 =>
            array (
                'id' => 225,
                'name' => 'plus',
                'icon_solid' => 'heroicon-s-plus',
                'icon_outline' => 'heroicon-o-plus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            225 =>
            array (
                'id' => 226,
                'name' => 'power',
                'icon_solid' => 'heroicon-s-power',
                'icon_outline' => 'heroicon-o-power',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            226 =>
            array (
                'id' => 227,
                'name' => 'presentation-chart-bar',
                'icon_solid' => 'heroicon-s-presentation-chart-bar',
                'icon_outline' => 'heroicon-o-presentation-chart-bar',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            227 =>
            array (
                'id' => 228,
                'name' => 'presentation-chart-line',
                'icon_solid' => 'heroicon-s-presentation-chart-line',
                'icon_outline' => 'heroicon-o-presentation-chart-line',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            228 =>
            array (
                'id' => 229,
                'name' => 'printer',
                'icon_solid' => 'heroicon-s-printer',
                'icon_outline' => 'heroicon-o-printer',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            229 =>
            array (
                'id' => 230,
                'name' => 'puzzle-piece',
                'icon_solid' => 'heroicon-s-puzzle-piece',
                'icon_outline' => 'heroicon-o-puzzle-piece',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            230 =>
            array (
                'id' => 231,
                'name' => 'qr-code',
                'icon_solid' => 'heroicon-s-qr-code',
                'icon_outline' => 'heroicon-o-qr-code',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            231 =>
            array (
                'id' => 232,
                'name' => 'question-mark-circle',
                'icon_solid' => 'heroicon-s-question-mark-circle',
                'icon_outline' => 'heroicon-o-question-mark-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            232 =>
            array (
                'id' => 233,
                'name' => 'queue-list',
                'icon_solid' => 'heroicon-s-queue-list',
                'icon_outline' => 'heroicon-o-queue-list',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            233 =>
            array (
                'id' => 234,
                'name' => 'radio',
                'icon_solid' => 'heroicon-s-radio',
                'icon_outline' => 'heroicon-o-radio',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            234 =>
            array (
                'id' => 235,
                'name' => 'receipt-percent',
                'icon_solid' => 'heroicon-s-receipt-percent',
                'icon_outline' => 'heroicon-o-receipt-percent',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            235 =>
            array (
                'id' => 236,
                'name' => 'receipt-refund',
                'icon_solid' => 'heroicon-s-receipt-refund',
                'icon_outline' => 'heroicon-o-receipt-refund',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            236 =>
            array (
                'id' => 237,
                'name' => 'rectangle-group',
                'icon_solid' => 'heroicon-s-rectangle-group',
                'icon_outline' => 'heroicon-o-rectangle-group',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            237 =>
            array (
                'id' => 238,
                'name' => 'rectangle-stack',
                'icon_solid' => 'heroicon-s-rectangle-stack',
                'icon_outline' => 'heroicon-o-rectangle-stack',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            238 =>
            array (
                'id' => 239,
                'name' => 'rocket-launch',
                'icon_solid' => 'heroicon-s-rocket-launch',
                'icon_outline' => 'heroicon-o-rocket-launch',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            239 =>
            array (
                'id' => 240,
                'name' => 'rss',
                'icon_solid' => 'heroicon-s-rss',
                'icon_outline' => 'heroicon-o-rss',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            240 =>
            array (
                'id' => 241,
                'name' => 'scale',
                'icon_solid' => 'heroicon-s-scale',
                'icon_outline' => 'heroicon-o-scale',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            241 =>
            array (
                'id' => 242,
                'name' => 'scissors',
                'icon_solid' => 'heroicon-s-scissors',
                'icon_outline' => 'heroicon-o-scissors',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            242 =>
            array (
                'id' => 243,
                'name' => 'server-stack',
                'icon_solid' => 'heroicon-s-server-stack',
                'icon_outline' => 'heroicon-o-server-stack',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            243 =>
            array (
                'id' => 244,
                'name' => 'server',
                'icon_solid' => 'heroicon-s-server',
                'icon_outline' => 'heroicon-o-server',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            244 =>
            array (
                'id' => 245,
                'name' => 'share',
                'icon_solid' => 'heroicon-s-share',
                'icon_outline' => 'heroicon-o-share',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            245 =>
            array (
                'id' => 246,
                'name' => 'shield-check',
                'icon_solid' => 'heroicon-s-shield-check',
                'icon_outline' => 'heroicon-o-shield-check',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            246 =>
            array (
                'id' => 247,
                'name' => 'shield-exclamation',
                'icon_solid' => 'heroicon-s-shield-exclamation',
                'icon_outline' => 'heroicon-o-shield-exclamation',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            247 =>
            array (
                'id' => 248,
                'name' => 'shopping-bag',
                'icon_solid' => 'heroicon-s-shopping-bag',
                'icon_outline' => 'heroicon-o-shopping-bag',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            248 =>
            array (
                'id' => 249,
                'name' => 'shopping-cart',
                'icon_solid' => 'heroicon-s-shopping-cart',
                'icon_outline' => 'heroicon-o-shopping-cart',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            249 =>
            array (
                'id' => 250,
                'name' => 'signal-slash',
                'icon_solid' => 'heroicon-s-signal-slash',
                'icon_outline' => 'heroicon-o-signal-slash',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            250 =>
            array (
                'id' => 251,
                'name' => 'signal',
                'icon_solid' => 'heroicon-s-signal',
                'icon_outline' => 'heroicon-o-signal',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            251 =>
            array (
                'id' => 252,
                'name' => 'sparkles',
                'icon_solid' => 'heroicon-s-sparkles',
                'icon_outline' => 'heroicon-o-sparkles',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            252 =>
            array (
                'id' => 253,
                'name' => 'speaker-wave',
                'icon_solid' => 'heroicon-s-speaker-wave',
                'icon_outline' => 'heroicon-o-speaker-wave',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            253 =>
            array (
                'id' => 254,
                'name' => 'speaker-x-mark',
                'icon_solid' => 'heroicon-s-speaker-x-mark',
                'icon_outline' => 'heroicon-o-speaker-x-mark',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            254 =>
            array (
                'id' => 255,
                'name' => 'square-2-stack',
                'icon_solid' => 'heroicon-s-square-2-stack',
                'icon_outline' => 'heroicon-o-square-2-stack',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            255 =>
            array (
                'id' => 256,
                'name' => 'square-3-stack-3d',
                'icon_solid' => 'heroicon-s-square-3-stack-3d',
                'icon_outline' => 'heroicon-o-square-3-stack-3d',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            256 =>
            array (
                'id' => 257,
                'name' => 'squares-2x2',
                'icon_solid' => 'heroicon-s-squares-2x2',
                'icon_outline' => 'heroicon-o-squares-2x2',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            257 =>
            array (
                'id' => 258,
                'name' => 'squares-plus',
                'icon_solid' => 'heroicon-s-squares-plus',
                'icon_outline' => 'heroicon-o-squares-plus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            258 =>
            array (
                'id' => 259,
                'name' => 'star',
                'icon_solid' => 'heroicon-s-star',
                'icon_outline' => 'heroicon-o-star',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            259 =>
            array (
                'id' => 260,
                'name' => 'stop-circle',
                'icon_solid' => 'heroicon-s-stop-circle',
                'icon_outline' => 'heroicon-o-stop-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            260 =>
            array (
                'id' => 261,
                'name' => 'stop',
                'icon_solid' => 'heroicon-s-stop',
                'icon_outline' => 'heroicon-o-stop',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            261 =>
            array (
                'id' => 262,
                'name' => 'sun',
                'icon_solid' => 'heroicon-s-sun',
                'icon_outline' => 'heroicon-o-sun',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            262 =>
            array (
                'id' => 263,
                'name' => 'swatch',
                'icon_solid' => 'heroicon-s-swatch',
                'icon_outline' => 'heroicon-o-swatch',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            263 =>
            array (
                'id' => 264,
                'name' => 'table-cells',
                'icon_solid' => 'heroicon-s-table-cells',
                'icon_outline' => 'heroicon-o-table-cells',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            264 =>
            array (
                'id' => 265,
                'name' => 'tag',
                'icon_solid' => 'heroicon-s-tag',
                'icon_outline' => 'heroicon-o-tag',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            265 =>
            array (
                'id' => 266,
                'name' => 'ticket',
                'icon_solid' => 'heroicon-s-ticket',
                'icon_outline' => 'heroicon-o-ticket',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            266 =>
            array (
                'id' => 267,
                'name' => 'trash',
                'icon_solid' => 'heroicon-s-trash',
                'icon_outline' => 'heroicon-o-trash',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            267 =>
            array (
                'id' => 268,
                'name' => 'trophy',
                'icon_solid' => 'heroicon-s-trophy',
                'icon_outline' => 'heroicon-o-trophy',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            268 =>
            array (
                'id' => 269,
                'name' => 'truck',
                'icon_solid' => 'heroicon-s-truck',
                'icon_outline' => 'heroicon-o-truck',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            269 =>
            array (
                'id' => 270,
                'name' => 'tv',
                'icon_solid' => 'heroicon-s-tv',
                'icon_outline' => 'heroicon-o-tv',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            270 =>
            array (
                'id' => 271,
                'name' => 'user-circle',
                'icon_solid' => 'heroicon-s-user-circle',
                'icon_outline' => 'heroicon-o-user-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            271 =>
            array (
                'id' => 272,
                'name' => 'user-group',
                'icon_solid' => 'heroicon-s-user-group',
                'icon_outline' => 'heroicon-o-user-group',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            272 =>
            array (
                'id' => 273,
                'name' => 'user-minus',
                'icon_solid' => 'heroicon-s-user-minus',
                'icon_outline' => 'heroicon-o-user-minus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            273 =>
            array (
                'id' => 274,
                'name' => 'user-plus',
                'icon_solid' => 'heroicon-s-user-plus',
                'icon_outline' => 'heroicon-o-user-plus',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            274 =>
            array (
                'id' => 275,
                'name' => 'user',
                'icon_solid' => 'heroicon-s-user',
                'icon_outline' => 'heroicon-o-user',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            275 =>
            array (
                'id' => 276,
                'name' => 'users',
                'icon_solid' => 'heroicon-s-users',
                'icon_outline' => 'heroicon-o-users',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            276 =>
            array (
                'id' => 277,
                'name' => 'variable',
                'icon_solid' => 'heroicon-s-variable',
                'icon_outline' => 'heroicon-o-variable',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            277 =>
            array (
                'id' => 278,
                'name' => 'video-camera-slash',
                'icon_solid' => 'heroicon-s-video-camera-slash',
                'icon_outline' => 'heroicon-o-video-camera-slash',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            278 =>
            array (
                'id' => 279,
                'name' => 'video-camera',
                'icon_solid' => 'heroicon-s-video-camera',
                'icon_outline' => 'heroicon-o-video-camera',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            279 =>
            array (
                'id' => 280,
                'name' => 'view-columns',
                'icon_solid' => 'heroicon-s-view-columns',
                'icon_outline' => 'heroicon-o-view-columns',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            280 =>
            array (
                'id' => 281,
                'name' => 'viewfinder-circle',
                'icon_solid' => 'heroicon-s-viewfinder-circle',
                'icon_outline' => 'heroicon-o-viewfinder-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            281 =>
            array (
                'id' => 282,
                'name' => 'wallet',
                'icon_solid' => 'heroicon-s-wallet',
                'icon_outline' => 'heroicon-o-wallet',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            282 =>
            array (
                'id' => 283,
                'name' => 'wifi',
                'icon_solid' => 'heroicon-s-wifi',
                'icon_outline' => 'heroicon-o-wifi',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            283 =>
            array (
                'id' => 284,
                'name' => 'window',
                'icon_solid' => 'heroicon-s-window',
                'icon_outline' => 'heroicon-o-window',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            284 =>
            array (
                'id' => 285,
                'name' => 'wrench-screwdriver',
                'icon_solid' => 'heroicon-s-wrench-screwdriver',
                'icon_outline' => 'heroicon-o-wrench-screwdriver',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            285 =>
            array (
                'id' => 286,
                'name' => 'wrench',
                'icon_solid' => 'heroicon-s-wrench',
                'icon_outline' => 'heroicon-o-wrench',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            286 =>
            array (
                'id' => 287,
                'name' => 'x-circle',
                'icon_solid' => 'heroicon-s-x-circle',
                'icon_outline' => 'heroicon-o-x-circle',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
            287 =>
            array (
                'id' => 288,
                'name' => 'x-mark',
                'icon_solid' => 'heroicon-s-x-mark',
                'icon_outline' => 'heroicon-o-x-mark',
                'created_at' => '2024-05-15 10:55:51',
                'updated_at' => '2024-05-15 10:55:51',
            ),
        ));


    }
}
